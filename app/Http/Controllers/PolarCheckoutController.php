<?php

namespace App\Http\Controllers;

use App\Analytics\ConversionAttributionRecorder;
use App\Payments\Providers\Polar\PolarApiClient;
use App\Payments\Providers\Polar\PolarPaymentProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use SoftTools\Affiliates\Facades\Affiliates;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class PolarCheckoutController extends Controller
{
    public function __construct(
        protected PolarPaymentProvider $provider,
        protected PolarApiClient $api,
        protected ConversionAttributionRecorder $attribution,
    ) {}

    public function start(Request $request, string $plan): RedirectResponse
    {
        if (! $this->provider->isEnabled()) {
            throw new NotFoundHttpException;
        }

        $productId = $this->provider->productIdForPlan($plan);

        if (! $productId) {
            abort(404, 'Polar product is not configured for this plan.');
        }

        $successUrl = route('checkout.success', [
            'provider' => PolarPaymentProvider::NAME,
        ]).'&checkout_id={CHECKOUT_ID}';

        $body = [
            'products' => [$productId],
            'success_url' => $successUrl,
        ];

        if ($metadata = Affiliates::checkoutMetadata($request)) {
            $body['metadata'] = $metadata;
        }

        try {
            $checkout = $this->api->createCheckout($body);
        } catch (\Throwable $e) {
            Log::error('Polar checkout session create failed', [
                'plan' => $plan,
                'message' => $e->getMessage(),
            ]);

            abort(502, 'Unable to start Polar checkout. Please try again.');
        }

        $url = $checkout['url'] ?? null;

        if (! is_string($url) || $url === '') {
            abort(502, 'Polar checkout did not return a URL.');
        }

        if (isset($checkout['id']) && is_string($checkout['id'])) {
            $this->attribution->record(PolarPaymentProvider::NAME, $checkout['id'], $request);
        }

        return redirect()->away($url);
    }
}
