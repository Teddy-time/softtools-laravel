<?php

namespace App\Http\Controllers;

use App\Services\LicenseService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Laravel\Paddle\Checkout;

class PricingController extends Controller
{
    public function __construct(protected LicenseService $licenses) {}

    public function home(): View
    {
        return view('pages.index', $this->checkoutData());
    }

    public function show(): View
    {
        return view('pages.pricing', $this->checkoutData());
    }

    public function success(Request $request): View
    {
        $transactionId = $request->query('_ptxn') ?: $request->query('transaction_id');
        $licenseKey = null;

        if (is_string($transactionId) && $transactionId !== '') {
            $license = $this->licenses->findByTransactionId($transactionId);
            if ($license?->isActive()) {
                $licenseKey = $license->key;
            }
        }

        return view('pages.checkout-success', [
            'transactionId' => is_string($transactionId) ? $transactionId : null,
            'licenseKey' => $licenseKey,
        ]);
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
