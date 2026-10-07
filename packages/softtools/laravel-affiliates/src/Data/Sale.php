<?php

namespace SoftTools\Affiliates\Data;

use Carbon\CarbonImmutable;

/**
 * A paid order reported by the host app (first payment, renewal or one-time).
 */
final class Sale
{
    /**
     * @param  int  $amount  Commissionable amount in minor units (net of tax and refunds).
     * @param  string|null  $referralCode  Code from checkout metadata, if any.
     */
    public function __construct(
        public readonly string $provider,
        public readonly string $orderId,
        public readonly int $amount,
        public readonly string $currency,
        public readonly string $customerEmail,
        public readonly CarbonImmutable $paidAt,
        public readonly ?string $referralCode = null,
        public readonly ?string $subscriptionId = null,
        public readonly ?string $customerReference = null,
    ) {}
}
