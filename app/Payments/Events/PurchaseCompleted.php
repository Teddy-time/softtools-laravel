<?php

namespace App\Payments\Events;

use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Events\Dispatchable;

/**
 * A new paid purchase (first subscription charge or one-time order).
 * Renewals do not fire this event.
 */
class PurchaseCompleted
{
    use Dispatchable;

    /**
     * @param  string  $eventId  Same id the success page receives (dedup key for ad pixels).
     */
    public function __construct(
        public readonly string $provider,
        public readonly string $eventId,
        public readonly User $user,
        public readonly string $plan,
        public readonly ?float $amount,
        public readonly ?string $currency,
        public readonly ?string $orderId,
        public readonly CarbonImmutable $occurredAt,
    ) {}
}
