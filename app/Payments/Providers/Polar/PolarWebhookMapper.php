<?php

namespace App\Payments\Providers\Polar;

use App\Models\License;
use App\Models\User;
use App\Payments\DTOs\PaymentFulfilled;
use App\Payments\DTOs\PaymentRevoked;
use App\Payments\Events\PurchaseCompleted;
use App\Services\LicenseService;
use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Log;

/**
 * Maps Polar webhook payloads onto SoftTools payment DTOs.
 */
class PolarWebhookMapper
{
    public function __construct(
        protected PolarPaymentProvider $provider,
        protected PolarCustomerProvisioner $provisioner,
        protected LicenseService $licenses,
    ) {}

    /**
     * @param  array<string, mixed>  $event
     */
    public function handle(array $event): void
    {
        $type = $event['type'] ?? null;
        $data = $event['data'] ?? null;

        if (! is_string($type) || ! is_array($data)) {
            return;
        }

        match ($type) {
            'subscription.active' => $this->fulfillSubscription($data),
            'subscription.updated' => $this->handleSubscriptionUpdated($data),
            'subscription.revoked', 'subscription.paused' => $this->revokeSubscription($data, PaymentRevoked::REASON_CANCELED),
            'order.paid' => $this->fulfillOrder($data),
            'order.refunded' => $this->revokeOrder($data),
            default => Log::debug('Unhandled Polar webhook', ['type' => $type]),
        };
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function handleSubscriptionUpdated(array $data): void
    {
        $status = $data['status'] ?? null;

        if (in_array($status, ['canceled', 'revoked', 'paused'], true)) {
            return;
        }

        if ($status === 'active') {
            $this->fulfillSubscription($data);
        }
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function fulfillSubscription(array $data): ?License
    {
        $subscriptionId = isset($data['id']) ? (string) $data['id'] : '';
        $customer = $data['customer'] ?? ($data['customer_id'] ?? null);

        if ($subscriptionId === '') {
            return null;
        }

        $user = $this->provisioner->provisionFromCustomer($customer);
        if (! $user) {
            Log::warning('Polar subscription fulfill: could not provision user', [
                'subscription_id' => $subscriptionId,
            ]);

            return null;
        }

        $productId = $this->productIdFromSubscription($data);
        $plan = $this->provider->planFromProductId($productId) ?? License::PLAN_MONTHLY;

        $expiresAt = null;
        if (! empty($data['current_period_end'])) {
            $expiresAt = Carbon::parse((string) $data['current_period_end'], 'UTC');
        }

        $checkoutId = isset($data['checkout_id']) ? (string) $data['checkout_id'] : null;

        return $this->licenses->fulfill(new PaymentFulfilled(
            provider: PolarPaymentProvider::NAME,
            user: $user,
            plan: $plan,
            subscriptionId: $subscriptionId,
            transactionId: $checkoutId,
            expiresAt: $expiresAt,
        ));
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function fulfillOrder(array $data): ?License
    {
        $orderId = isset($data['id']) ? (string) $data['id'] : '';
        $billingReason = $data['billing_reason'] ?? null;
        $customer = $data['customer'] ?? ($data['customer_id'] ?? null);
        $subscriptionId = isset($data['subscription_id']) ? (string) $data['subscription_id'] : null;

        if ($orderId === '') {
            return null;
        }

        // Subscription renewals / first charges: attach order id for success-page poll.
        if (in_array($billingReason, ['subscription_create', 'subscription_cycle', 'subscription_update'], true)) {
            $license = null;

            if ($subscriptionId) {
                $this->licenses->attachTransactionId(
                    PolarPaymentProvider::NAME,
                    $subscriptionId,
                    $orderId,
                );

                $license = $this->licenses->findByTransactionId(
                    PolarPaymentProvider::NAME,
                    $orderId,
                );
            }

            if ($billingReason === 'subscription_create') {
                $this->dispatchPurchaseCompleted($data, $license?->user);
            }

            return $license;
        }

        // One-time purchase (lifetime).
        if ($billingReason !== 'purchase' && $billingReason !== null) {
            return null;
        }

        $user = $this->provisioner->provisionFromCustomer($customer);
        if (! $user) {
            Log::warning('Polar order fulfill: could not provision user', ['order_id' => $orderId]);

            return null;
        }

        $productId = $this->productIdFromOrder($data);
        $plan = $this->provider->planFromProductId($productId);

        if ($plan !== License::PLAN_LIFETIME && $billingReason === 'purchase') {
            // One-time non-lifetime product — treat as lifetime-style grant without expiry.
            $plan = $plan ?? License::PLAN_LIFETIME;
        }

        if ($plan === null) {
            $plan = License::PLAN_LIFETIME;
        }

        $checkoutId = isset($data['checkout_id']) ? (string) $data['checkout_id'] : null;
        // Prefer checkout_id for success-page poll (Polar redirects with checkout_id).
        $transactionId = $checkoutId ?: $orderId;

        $license = $this->licenses->fulfill(new PaymentFulfilled(
            provider: PolarPaymentProvider::NAME,
            user: $user,
            plan: $plan,
            subscriptionId: null,
            transactionId: $transactionId,
            expiresAt: null,
        ));

        $this->dispatchPurchaseCompleted($data, $user, $plan);

        return $license;
    }

    /**
     * Fire PurchaseCompleted for a first payment. The event id is the
     * checkout id, which is also what the success page receives.
     * Never throws: fulfillment must not depend on tracking.
     *
     * @param  array<string, mixed>  $data  order payload
     */
    protected function dispatchPurchaseCompleted(array $data, ?User $user, ?string $plan = null): void
    {
        try {
            $this->firePurchaseCompleted($data, $user, $plan);
        } catch (\Throwable $e) {
            Log::warning('PurchaseCompleted dispatch failed', [
                'order_id' => $data['id'] ?? null,
                'message' => $e->getMessage(),
            ]);
        }
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function firePurchaseCompleted(array $data, ?User $user, ?string $plan): void
    {
        $orderId = isset($data['id']) ? (string) $data['id'] : null;
        $checkoutId = isset($data['checkout_id']) ? (string) $data['checkout_id'] : null;
        $eventId = $checkoutId ?: $orderId;

        if (! $eventId) {
            return;
        }

        $user ??= $this->provisioner->provisionFromCustomer($data['customer'] ?? ($data['customer_id'] ?? null));
        if (! $user) {
            return;
        }

        $plan ??= $this->provider->planFromProductId($this->productIdFromOrder($data)) ?? License::PLAN_MONTHLY;

        $amount = null;
        foreach (['net_amount', 'subtotal_amount', 'amount', 'total_amount'] as $key) {
            if (isset($data[$key]) && is_numeric($data[$key])) {
                $amount = ((int) $data[$key]) / 100;
                break;
            }
        }

        $currency = isset($data['currency']) && is_string($data['currency'])
            ? strtoupper($data['currency'])
            : null;

        $occurredAt = ! empty($data['created_at'])
            ? CarbonImmutable::parse((string) $data['created_at'], 'UTC')
            : CarbonImmutable::now('UTC');

        PurchaseCompleted::dispatch(
            PolarPaymentProvider::NAME,
            $eventId,
            $user,
            $plan,
            $amount,
            $currency,
            $orderId,
            $occurredAt,
        );
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function revokeSubscription(array $data, string $reason): void
    {
        $subscriptionId = isset($data['id']) ? (string) $data['id'] : null;

        if (! $subscriptionId) {
            return;
        }

        $this->licenses->revoke(new PaymentRevoked(
            provider: PolarPaymentProvider::NAME,
            subscriptionId: $subscriptionId,
            transactionId: null,
            reason: $reason,
        ));
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function revokeOrder(array $data): void
    {
        $orderId = isset($data['id']) ? (string) $data['id'] : null;
        $checkoutId = isset($data['checkout_id']) ? (string) $data['checkout_id'] : null;
        $subscriptionId = isset($data['subscription_id']) ? (string) $data['subscription_id'] : null;

        $this->licenses->revoke(new PaymentRevoked(
            provider: PolarPaymentProvider::NAME,
            subscriptionId: $subscriptionId,
            transactionId: $checkoutId ?: $orderId,
            reason: PaymentRevoked::REASON_REFUNDED,
        ));
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function productIdFromSubscription(array $data): ?string
    {
        if (isset($data['product_id']) && is_string($data['product_id'])) {
            return $data['product_id'];
        }

        if (isset($data['product']['id']) && is_string($data['product']['id'])) {
            return $data['product']['id'];
        }

        $items = $data['items'] ?? [];
        if (is_array($items) && isset($items[0]['product_id']) && is_string($items[0]['product_id'])) {
            return $items[0]['product_id'];
        }

        if (is_array($items) && isset($items[0]['product']['id']) && is_string($items[0]['product']['id'])) {
            return $items[0]['product']['id'];
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function productIdFromOrder(array $data): ?string
    {
        $items = $data['items'] ?? [];
        if (! is_array($items) || $items === []) {
            return isset($data['product_id']) && is_string($data['product_id'])
                ? $data['product_id']
                : null;
        }

        $first = $items[0] ?? null;
        if (! is_array($first)) {
            return null;
        }

        if (isset($first['product_id']) && is_string($first['product_id'])) {
            return $first['product_id'];
        }

        if (isset($first['product']['id']) && is_string($first['product']['id'])) {
            return $first['product']['id'];
        }

        return null;
    }
}
