<?php

namespace App\Payments\Providers\Polar;

use App\Models\License;
use App\Payments\CheckoutViewModel;
use App\Payments\Contracts\PaymentProvider;

class PolarPaymentProvider implements PaymentProvider
{
    public const NAME = 'polar';

    public function __construct(
        protected PolarApiClient $api,
    ) {}

    public function name(): string
    {
        return self::NAME;
    }

    public function isEnabled(): bool
    {
        return in_array(self::NAME, config('payments.providers', []), true);
    }

    public function checkout(string $plan): ?CheckoutViewModel
    {
        $productId = $this->productIdForPlan($plan);

        if (! filled($productId)) {
            return null;
        }

        return new CheckoutViewModel(self::NAME, $plan, [
            'product_id' => $productId,
            'plan' => $plan,
        ]);
    }

    public function planFromPriceId(?string $priceId): ?string
    {
        return $this->planFromProductId($priceId);
    }

    public function planFromProductId(?string $productId): ?string
    {
        if (! $productId) {
            return null;
        }

        return match ($productId) {
            config('payments.polar.product_monthly') => License::PLAN_MONTHLY,
            config('payments.polar.product_yearly') => License::PLAN_YEARLY,
            config('payments.polar.product_lifetime') => License::PLAN_LIFETIME,
            config('payments.polar.product_test') => License::PLAN_MONTHLY,
            default => null,
        };
    }

    public function productIdForPlan(string $plan): ?string
    {
        $productId = match ($plan) {
            License::PLAN_MONTHLY => config('payments.polar.product_monthly'),
            License::PLAN_YEARLY => config('payments.polar.product_yearly'),
            License::PLAN_LIFETIME => config('payments.polar.product_lifetime'),
            'test' => config('payments.polar.product_test'),
            default => null,
        };

        return filled($productId) ? (string) $productId : null;
    }

    public function sandboxAllowsCheckoutDuringVerification(): bool
    {
        return $this->api->isSandbox();
    }

    public function resolveLicenseByTransactionId(string $transactionId): ?License
    {
        // Prefer licenses already stored by webhook (order id or checkout id).
        $existing = License::query()
            ->where('provider', self::NAME)
            ->where('provider_transaction_id', $transactionId)
            ->where('status', License::STATUS_ACTIVE)
            ->latest('id')
            ->first();

        if ($existing) {
            return $existing;
        }

        // Race window: success page has checkout_id before order id is attached.
        try {
            $checkout = $this->api->getCheckout($transactionId);
        } catch (\Throwable) {
            return null;
        }

        if (! is_array($checkout)) {
            return null;
        }

        $orderId = $checkout['order_id'] ?? null;
        if (is_string($orderId) && $orderId !== '') {
            return License::query()
                ->where('provider', self::NAME)
                ->where('provider_transaction_id', $orderId)
                ->where('status', License::STATUS_ACTIVE)
                ->latest('id')
                ->first();
        }

        $subscriptionId = $checkout['subscription_id'] ?? null;
        if (is_string($subscriptionId) && $subscriptionId !== '') {
            return License::query()
                ->where('provider', self::NAME)
                ->where('provider_subscription_id', $subscriptionId)
                ->where('status', License::STATUS_ACTIVE)
                ->latest('id')
                ->first();
        }

        return null;
    }
}
