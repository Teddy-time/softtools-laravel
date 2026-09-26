<?php

namespace App\Http\Controllers;

use App\Payments\Providers\Polar\PolarWebhookMapper;
use App\Payments\Providers\Polar\PolarWebhookVerifier;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class PolarWebhookController extends Controller
{
    public function __construct(
        protected PolarWebhookVerifier $verifier,
        protected PolarWebhookMapper $mapper,
    ) {}

    public function __invoke(Request $request): Response
    {
        if (! $this->verifier->isValid($request)) {
            Log::warning('Polar webhook signature verification failed');

            return response('Invalid signature', 403);
        }

        /** @var array<string, mixed>|null $event */
        $event = json_decode($request->getContent(), true);

        if (! is_array($event)) {
            return response('Invalid payload', 400);
        }

        try {
            $this->mapper->handle($event);
        } catch (\Throwable $e) {
            Log::error('Polar webhook handling failed', [
                'type' => $event['type'] ?? null,
                'message' => $e->getMessage(),
            ]);

            return response('Webhook handler error', 500);
        }

        return response('', 202);
    }
}
