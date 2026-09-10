<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Laravel\Paddle\Checkout;

class PricingController extends Controller
{
    public function home(): View
    {
        return view('pages.index', $this->checkoutData());
    }

    public function show(): View
    {
        return view('pages.pricing', $this->checkoutData());
    }

    public function success(): View
    {
        return view('pages.checkout-success');
    }

    /**
     * @return array{checkoutMonthly: ?Checkout, checkoutYearly: ?Checkout, checkoutLifetime: ?Checkout}
     */
    private function checkoutData(): array
    {
        return [
            'checkoutMonthly' => $this->guestCheckout(config('extension.paddle_price_pro_monthly')),
            'checkoutYearly' => $this->guestCheckout(config('extension.paddle_price_pro_yearly')),
            'checkoutLifetime' => $this->guestCheckout(config('extension.paddle_price_pro_lifetime')),
        ];
    }

    private function guestCheckout(?string $priceId): ?Checkout
    {
        if (! filled($priceId)) {
            return null;
        }

        return Checkout::guest([$priceId])
            ->returnTo(route('checkout.success'));
    }
}
