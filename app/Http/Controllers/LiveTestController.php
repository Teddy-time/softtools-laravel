<?php

namespace App\Http\Controllers;

use App\Payments\PaymentProviderManager;
use App\Payments\Providers\Paddle\PaddlePaymentProvider;
use Illuminate\View\View;

class LiveTestController extends Controller
{
    public function __construct(
        protected PaymentProviderManager $payments,
    ) {}

    public function show(): View
    {
        $checkout = null;

        if ($this->payments->isEnabled(PaddlePaymentProvider::NAME)) {
            $checkout = $this->payments->require(PaddlePaymentProvider::NAME)->checkout('test');
        }

        return view('pages.livetest', [
            'checkout' => $checkout,
        ]);
    }
}
