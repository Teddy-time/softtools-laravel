<?php

namespace App\Payments\Providers\Paddle;

use App\Models\License;
use App\Models\User;
use App\Payments\CheckoutViewModel;
use App\Payments\Contracts\PaymentProvider;
use Laravel\Paddle\Cashier;
use Laravel\Paddle\Checkout;
use SoftTools\Affiliates\Facades\Affiliates;

class PaddlePaymentProvider implements PaymentProvider
{
    public const NAME = 'paddle';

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
        $priceId = match ($plan) {
            License::PLAN_MONTHLY => config('payments.paddle.price_monthly'),
            License::PLAN_YEARLY => config('payments.paddle.price_yearly'),
            License::PLAN_LIFETIME => config('payments.paddle.price_lifetime'),
            'test' => config('payments.paddle.price_test'),
            default => null,
        };

        if (! filled($priceId)) {
            return null;
        }

        $checkout = Checkout::guest([$priceId])
            ->returnTo(route('checkout.success', ['provider' => self::NAME]));

        if ($affiliate = Affiliates::checkoutMetadata()) {
            $checkout->customData($affiliate);
        }

        return new CheckoutViewModel(self::NAME, $plan, $checkout);
    }

    public function planFromPriceId(?string $priceId): ?string
    {
        if (! $priceId) {
            return null;
        }

        return match ($priceId) {
            config('payments.paddle.price_monthly') => License::PLAN_MONTHLY,
            config('payments.paddle.price_yearly') => License::PLAN_YEARLY,
            config('payments.paddle.price_lifetime') => License::PLAN_LIFETIME,
            config('payments.paddle.price_test') => License::PLAN_MONTHLY,
            default => null,
        };
    }

    public function sandboxAllowsCheckoutDuringVerification(): bool
    {
        return (bool) config('cashier.sandbox');
    }

    public function resolveLicenseByTransactionId(string $transactionId): ?License
    {
        $transaction = Cashier::$transactionModel::query()
            ->where('paddle_id', $transactionId)
            ->first();

        if (! $transaction?->billable instanceof User) {
            return null;
        }

        return License::query()
            ->where('user_id', $transaction->billable->id)
            ->where('provider', self::NAME)
            ->where('status', License::STATUS_ACTIVE)
            ->latest('id')
            ->first();
    }
}
