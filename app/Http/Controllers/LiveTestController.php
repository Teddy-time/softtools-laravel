<?php

namespace App\Http\Controllers;

use Illuminate\View\View;
use Laravel\Paddle\Checkout;

class LiveTestController extends Controller
{
    public function show(): View
    {
        $priceId = config('extension.paddle_price_pro_test');
        $checkout = null;

        if (filled($priceId)) {
            $checkout = Checkout::guest([$priceId])
                ->returnTo(route('checkout.success'));
        }

        return view('pages.livetest', [
            'checkout' => $checkout,
        ]);
    }
}
