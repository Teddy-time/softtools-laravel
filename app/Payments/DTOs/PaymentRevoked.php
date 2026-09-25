<?php

namespace App\Payments\DTOs;

class PaymentRevoked
{
    public const REASON_CANCELED = 'canceled';

    public const REASON_REFUNDED = 'refunded';

    public const REASON_CHARGEBACK = 'chargeback';

    public function __construct(
        public readonly string $provider,
        public readonly ?string $subscriptionId = null,
        public readonly ?string $transactionId = null,
        public readonly string $reason = self::REASON_CANCELED,
    ) {}
}
