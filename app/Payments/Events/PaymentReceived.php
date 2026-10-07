<?php

namespace App\Payments\Events;

use Carbon\CarbonImmutable;
use Illuminate\Foundation\Events\Dispatchable;

/**
 * Any paid order: first payment, renewal, upgrade or one-time purchase.
 * Use PurchaseCompleted for "new customer" conversions instead.
 */
class PaymentReceived
{
    use Dispatchable;

    /**
     * @param  int  $amount  Net amount in minor units (after discounts, before tax).
     * @param  array<string, mixed>  $metadata  Checkout metadata carried onto the order.
     */
    public function __construct(
        public readonly string $provider,
        public readonly string $orderId,
        public readonly int $amount,
        public readonly string $currency,
        public readonly string $customerEmail,
        public readonly CarbonImmutable $paidAt,
        public readonly array $metadata = [],
        public readonly ?string $subscriptionId = null,
        public readonly ?string $customerId = null,
        public readonly ?string $billingReason = null,
    ) {}
}
