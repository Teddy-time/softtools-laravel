<?php

namespace App\Http\Controllers;

use App\Payments\PaymentProviderManager;
use App\Services\LicenseService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PricingController extends Controller
{
    public function __construct(
        protected LicenseService $licenses,
        protected PaymentProviderManager $payments,
    ) {}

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
        $transactionId = $request->query('_ptxn')
            ?: $request->query('transaction_id')
            ?: $request->query('checkout_id');
        $provider = $request->query('provider') ?: config('payments.default', 'polar');
        $licenseKey = null;
        $plan = null;

        if (is_string($transactionId) && $transactionId !== '' && is_string($provider) && $provider !== '') {
            $license = $this->licenses->findByTransactionId($provider, $transactionId);
            if ($license?->isActive()) {
                $licenseKey = $license->key;
                $plan = $license->plan;
            }
        }

        return view('pages.checkout-success', [
            'transactionId' => is_string($transactionId) && $transactionId !== '' ? $transactionId : null,
            'provider' => is_string($provider) ? $provider : config('payments.default', 'polar'),
            'licenseKey' => $licenseKey,
            'plan' => $plan,
        ]);
    }

    /**
     * @return array{
     *     checkoutMonthly: ?\App\Payments\CheckoutViewModel,
     *     checkoutYearly: ?\App\Payments\CheckoutViewModel,
     *     checkoutLifetime: ?\App\Payments\CheckoutViewModel,
     *     gateProCheckout: bool,
     * }
     */
    private function checkoutData(): array
    {
        $provider = $this->payments->default();

        $underVerification = (bool) config('extension.under_verification', false);
        $gateProCheckout = $underVerification && ! $provider->sandboxAllowsCheckoutDuringVerification();

        return [
            'checkoutMonthly' => $provider->checkout('monthly'),
            'checkoutYearly' => $provider->checkout('yearly'),
            'checkoutLifetime' => $provider->checkout('lifetime'),
            'gateProCheckout' => $gateProCheckout,
        ];
    }
}
