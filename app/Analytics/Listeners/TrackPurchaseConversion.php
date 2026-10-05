<?php

namespace App\Analytics\Listeners;

use App\Analytics\AnalyticsManager;
use App\Analytics\DTOs\ConversionEvent;
use App\Analytics\DTOs\UserData;
use App\Analytics\Enums\EventType;
use App\Models\ConversionAttribution;
use App\Payments\Events\PurchaseCompleted;
use Illuminate\Support\Facades\Log;

/**
 * Sends server-side Purchase conversions once per checkout, enriched with
 * the browser context captured at checkout start.
 */
class TrackPurchaseConversion
{
    public function __construct(
        protected AnalyticsManager $analytics,
    ) {}

    public function handle(PurchaseCompleted $purchase): void
    {
        if ($this->analytics->serverTrackers() === []) {
            return;
        }

        $attribution = ConversionAttribution::firstOrCreate(
            ['provider' => $purchase->provider, 'checkout_id' => $purchase->eventId],
            ['user_id' => $purchase->user->getKey(), 'consent' => ! config('analytics.consent.required', false)],
        );

        if (! $attribution->claimServerTracking()) {
            return;
        }

        if ($attribution->user_id === null) {
            $attribution->update(['user_id' => $purchase->user->getKey()]);
        }

        if (config('analytics.consent.required', false) && ! $attribution->consent) {
            Log::channel('analytics')->info('Conversion skipped: no consent', ['event_id' => $purchase->eventId]);

            return;
        }

        $this->analytics->dispatch(new ConversionEvent(
            eventId: $purchase->eventId,
            type: EventType::Purchase,
            occurredAt: $purchase->occurredAt,
            user: new UserData(
                email: $purchase->user->email,
                externalId: (string) $purchase->user->getKey(),
                ip: $attribution->ip,
                userAgent: $attribution->user_agent,
                clickIds: $attribution->click_ids ?? [],
                cookies: $attribution->cookies ?? [],
            ),
            value: $purchase->amount ?? $this->planPrice($purchase->plan),
            currency: $purchase->currency ?? (string) config('seo.currency', 'USD'),
            contentIds: [$purchase->plan],
            sourceUrl: $attribution->landing_url ?: (config('app.url') ?: null),
        ));
    }

    protected function planPrice(string $plan): ?float
    {
        $price = config("payments.plan_prices.{$plan}");

        return is_numeric($price) ? (float) $price : null;
    }
}
