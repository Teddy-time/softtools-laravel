<?php

namespace App\Payments;

/**
 * Provider-agnostic checkout payload for Blade.
 *
 * $payload holds vendor-specific data (e.g. Cashier Checkout for Paddle).
 * Views switch on $provider and never import vendor SDKs directly.
 */
class CheckoutViewModel
{
    /**
     * @param  mixed  $payload
     */
    public function __construct(
        public readonly string $provider,
        public readonly string $plan,
        public readonly mixed $payload,
    ) {}

    public function isReady(): bool
    {
        return $this->payload !== null;
    }
}
