<?php

namespace App\Payments\Events;

use Carbon\CarbonImmutable;
use Illuminate\Foundation\Events\Dispatchable;

class PaymentRefunded
{
    use Dispatchable;

    /**
     * @param  int|null  $totalRefunded  Cumulative refunded net amount in minor units; null if unknown (treated as full).
     */
    public function __construct(
        public readonly string $provider,
        public readonly string $orderId,
        public readonly ?int $totalRefunded,
        public readonly CarbonImmutable $refundedAt,
    ) {}
}
