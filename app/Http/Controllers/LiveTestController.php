<?php

namespace App\Http\Controllers;

use App\Payments\PaymentProviderManager;
use Illuminate\View\View;

class LiveTestController extends Controller
{
    public function __construct(
        protected PaymentProviderManager $payments,
    ) {}

    public function show(): View
    {
        $checkout = null;

        try {
            $provider = $this->payments->default();
            $checkout = $provider->checkout('test');
        } catch (\Throwable) {
            $checkout = null;
        }

        return view('pages.livetest', [
            'checkout' => $checkout,
        ]);
    }
}
