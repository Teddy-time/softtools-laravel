<?php

namespace App\Payments\Contracts;

use App\Models\License;
use App\Payments\CheckoutViewModel;

interface PaymentProvider
{
    public function name(): string;

    public function isEnabled(): bool;

    /**
     * Build checkout UI data for a plan key (monthly|yearly|lifetime|test).
     */
    public function checkout(string $plan): ?CheckoutViewModel;

    public function planFromPriceId(?string $priceId): ?string;

    /**
     * Whether sandbox/test mode may open checkout while store verification gates paid CTAs.
     */
    public function sandboxAllowsCheckoutDuringVerification(): bool;

    /**
     * Optional provider-owned lookup when licenses.provider_transaction_id is not set yet
     * (e.g. race between redirect and webhook). Return null if unsupported.
     */
    public function resolveLicenseByTransactionId(string $transactionId): ?License;
}
