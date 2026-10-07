<?php

namespace App\Payments\Providers\Paddle;

use App\Models\License;
use App\Models\User;
use App\Payments\DTOs\PaymentFulfilled;
use App\Payments\DTOs\PaymentRevoked;
use App\Payments\Events\PaymentReceived;
use App\Payments\Events\PaymentRefunded;
use App\Services\LicenseService;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Log;
use Laravel\Paddle\Cashier;

/**
 * Maps Paddle Billing webhook payloads onto SoftTools payment DTOs.
 * Vendor payload shapes stay here so LicenseService never imports Cashier.
 */
class PaddleWebhookMapper
{
    public function __construct(
        protected PaddlePaymentProvider $provider,
        protected LicenseService $licenses,
    ) {}

    /**
     * @param  array<string, mixed>  $payload
     */
    public function fulfillSubscription(array $payload): ?License
    {
        $event = $this->subscriptionFulfilled($payload);

        return $event ? $this->licenses->fulfill($event) : null;
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function fulfillTransaction(array $payload): ?License
    {
        $data = $payload['data'] ?? [];
        $customerId = $data['customer_id'] ?? null;
        $transactionId = $data['id'] ?? null;

        if (! $customerId || ! $transactionId) {
            return null;
        }

        $isLifetime = false;

        foreach ($data['items'] ?? [] as $item) {
            $priceId = $item['price']['id'] ?? $item['price_id'] ?? null;
            if ($this->provider->planFromPriceId($priceId) === License::PLAN_LIFETIME) {
                $isLifetime = true;
                break;
            }
        }

        // Subscription renewals / first charges also emit transaction.completed.
        // Attach transaction id for checkout-success lookup; only issue for lifetime.
        if (! $isLifetime) {
            if (! empty($data['subscription_id'])) {
                $this->licenses->attachTransactionId(
                    PaddlePaymentProvider::NAME,
                    $data['subscription_id'],
                    $transactionId,
                );

                return $this->licenses->findByTransactionId(
                    PaddlePaymentProvider::NAME,
                    $transactionId,
                );
            }

            return null;
        }

        $billable = Cashier::findBillable($customerId);

        if (! $billable instanceof User) {
            return null;
        }

        return $this->licenses->fulfill(new PaymentFulfilled(
            provider: PaddlePaymentProvider::NAME,
            user: $billable,
            plan: License::PLAN_LIFETIME,
            subscriptionId: null,
            transactionId: $transactionId,
            expiresAt: null,
        ));
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function revokeSubscription(array $payload): void
    {
        $subscriptionId = $payload['data']['id'] ?? null;

        if (! $subscriptionId) {
            return;
        }

        $this->licenses->revoke(new PaymentRevoked(
            provider: PaddlePaymentProvider::NAME,
            subscriptionId: $subscriptionId,
            transactionId: null,
            reason: PaymentRevoked::REASON_CANCELED,
        ));
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function revokeAdjustment(array $payload): void
    {
        $data = $payload['data'] ?? [];
        $status = $data['status'] ?? null;
        $action = $data['action'] ?? null;

        if ($status !== 'approved') {
            return;
        }

        if (! in_array($action, ['refund', 'chargeback', 'chargeback_warning'], true)) {
            return;
        }

        $reason = in_array($action, ['chargeback', 'chargeback_warning'], true)
            ? PaymentRevoked::REASON_CHARGEBACK
            : PaymentRevoked::REASON_REFUNDED;

        $this->licenses->revoke(new PaymentRevoked(
            provider: PaddlePaymentProvider::NAME,
            subscriptionId: $data['subscription_id'] ?? null,
            transactionId: $data['transaction_id'] ?? null,
            reason: $reason,
        ));
    }

    /**
     * Fire PaymentReceived for a completed transaction (first payments and renewals).
     * Never throws: side systems (affiliates) must not fail fulfillment.
     *
     * @param  array<string, mixed>  $payload  transaction.completed
     */
    public function recordPaymentReceived(array $payload): void
    {
        $this->dispatchSafely('PaymentReceived', $payload, function () use ($payload) {
            $data = $payload['data'] ?? [];
            $transactionId = isset($data['id']) ? (string) $data['id'] : '';
            $customerId = isset($data['customer_id']) ? (string) $data['customer_id'] : '';
            $totals = $data['details']['totals'] ?? [];

            if ($transactionId === '' || $customerId === '' || ! is_numeric($totals['total'] ?? null)) {
                return;
            }

            $email = Cashier::findBillable($customerId)?->email;

            if (! $email) {
                Log::warning('PaymentReceived skipped: no customer email', ['transaction_id' => $transactionId]);

                return;
            }

            $paidAt = $data['billed_at'] ?? $data['created_at'] ?? null;

            PaymentReceived::dispatch(
                PaddlePaymentProvider::NAME,
                $transactionId,
                (int) $totals['total'] - (int) ($totals['tax'] ?? 0),
                strtoupper((string) ($data['currency_code'] ?? $totals['currency_code'] ?? 'USD')),
                $email,
                $paidAt ? CarbonImmutable::parse((string) $paidAt, 'UTC') : CarbonImmutable::now('UTC'),
                is_array($data['custom_data'] ?? null) ? $data['custom_data'] : [],
                isset($data['subscription_id']) ? (string) $data['subscription_id'] : null,
                $customerId,
                isset($data['origin']) ? (string) $data['origin'] : null,
            );
        });
    }

    /**
     * Fire PaymentRefunded for an approved refund or chargeback adjustment.
     *
     * @param  array<string, mixed>  $payload  adjustment.created / adjustment.updated
     */
    public function recordPaymentRefunded(array $payload): void
    {
        $this->dispatchSafely('PaymentRefunded', $payload, function () use ($payload) {
            $data = $payload['data'] ?? [];
            $transactionId = isset($data['transaction_id']) ? (string) $data['transaction_id'] : '';

            if ($transactionId === ''
                || ($data['status'] ?? null) !== 'approved'
                || ! in_array($data['action'] ?? null, ['refund', 'chargeback', 'chargeback_warning'], true)) {
                return;
            }

            // Paddle reports each adjustment separately rather than a running total, so
            // a partial refund passes its own pre-tax amount; several partial refunds on
            // one transaction count as the largest of them.
            $partial = ($data['action'] === 'refund' && ($data['type'] ?? 'full') === 'partial')
                ? (int) ($data['totals']['subtotal'] ?? 0)
                : null;

            PaymentRefunded::dispatch(
                PaddlePaymentProvider::NAME,
                $transactionId,
                $partial,
                CarbonImmutable::now('UTC'),
            );
        });
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    protected function dispatchSafely(string $event, array $payload, callable $dispatch): void
    {
        try {
            $dispatch();
        } catch (\Throwable $e) {
            Log::warning($event.' dispatch failed', [
                'id' => $payload['data']['id'] ?? null,
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    protected function subscriptionFulfilled(array $payload): ?PaymentFulfilled
    {
        $data = $payload['data'] ?? [];
        $customerId = $data['customer_id'] ?? null;
        $subscriptionId = $data['id'] ?? null;

        if (! $customerId || ! $subscriptionId) {
            return null;
        }

        $billable = Cashier::findBillable($customerId);

        if (! $billable instanceof User) {
            return null;
        }

        $priceId = $data['items'][0]['price']['id'] ?? null;
        $plan = $this->provider->planFromPriceId($priceId) ?? License::PLAN_MONTHLY;

        $expiresAt = null;
        if (! empty($data['current_billing_period']['ends_at'])) {
            $expiresAt = Carbon::parse($data['current_billing_period']['ends_at'], 'UTC');
        } elseif (! empty($data['next_billed_at'])) {
            $expiresAt = Carbon::parse($data['next_billed_at'], 'UTC');
        }

        return new PaymentFulfilled(
            provider: PaddlePaymentProvider::NAME,
            user: $billable,
            plan: $plan,
            subscriptionId: $subscriptionId,
            transactionId: null,
            expiresAt: $expiresAt,
        );
    }
}
