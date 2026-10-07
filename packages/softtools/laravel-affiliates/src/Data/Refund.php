<?php

namespace SoftTools\Affiliates\Data;

use Carbon\CarbonImmutable;

/**
 * A refund on a previously reported order.
 */
final class Refund
{
    /**
     * @param  int|null  $totalRefunded  Cumulative refunded amount in minor units for the order,
     *                                   on the same basis as Sale::$amount. Null means fully refunded.
     */
    public function __construct(
        public readonly string $provider,
        public readonly string $orderId,
        public readonly ?int $totalRefunded = null,
        public readonly ?CarbonImmutable $refundedAt = null,
    ) {}
}
