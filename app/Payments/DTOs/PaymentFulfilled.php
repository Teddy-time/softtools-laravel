<?php

namespace App\Payments\DTOs;

use App\Models\User;
use Carbon\Carbon;

class PaymentFulfilled
{
    public function __construct(
        public readonly string $provider,
        public readonly User $user,
        public readonly string $plan,
        public readonly ?string $subscriptionId = null,
        public readonly ?string $transactionId = null,
        public readonly ?Carbon $expiresAt = null,
    ) {}
}
