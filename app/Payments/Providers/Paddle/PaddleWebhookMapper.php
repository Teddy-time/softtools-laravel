<?php

namespace App\Payments\Providers\Paddle;

use App\Models\License;
use App\Models\User;
use App\Payments\DTOs\PaymentFulfilled;
use App\Payments\DTOs\PaymentRevoked;
use App\Services\LicenseService;
use Carbon\Carbon;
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
