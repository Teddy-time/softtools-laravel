<?php

namespace App\Payments\Providers\Polar;

use Illuminate\Http\Request;
use StandardWebhooks\Webhook;
use StandardWebhooks\Exception\WebhookVerificationException;
use Throwable;

/**
 * Verifies Polar webhook signatures via Standard Webhooks.
 *
 * Secrets generated on/after 2026-09-08 use Standard Webhooks (pass whsec_ as-is).
 * Older Polar HMAC secrets: try base64-encoding the full whsec_ string.
 *
 * @see https://polar.sh/docs/integrate/webhooks/delivery
 */
class PolarWebhookVerifier
{
    public function isValid(Request $request): bool
    {
        $secret = (string) config('payments.polar.webhook_secret');

        if ($secret === '') {
            return false;
        }

        $headers = [
            'webhook-id' => $request->header('webhook-id'),
            'webhook-signature' => $request->header('webhook-signature'),
            'webhook-timestamp' => $request->header('webhook-timestamp'),
        ];

        if (! $headers['webhook-id'] || ! $headers['webhook-signature'] || ! $headers['webhook-timestamp']) {
            return false;
        }

        $body = $request->getContent();

        try {
            (new Webhook($secret))->verify($body, $headers);

            return true;
        } catch (WebhookVerificationException|Throwable) {
            // Legacy Polar HMAC: key is UTF-8 bytes of the full whsec_… string.
        }

        try {
            (new Webhook(base64_encode($secret)))->verify($body, $headers);

            return true;
        } catch (WebhookVerificationException|Throwable) {
            return false;
        }
    }
}
