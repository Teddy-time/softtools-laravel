<?php

namespace SoftTools\Affiliates\Events;

use Illuminate\Foundation\Events\Dispatchable;
use SoftTools\Affiliates\Models\AffiliateCommission;

/**
 * A refund reduced or reversed a commission. $adjustment is set when the
 * commission had already been paid and a negative adjustment was created.
 */
class CommissionAdjusted
{
    use Dispatchable;

    public function __construct(
        public readonly AffiliateCommission $commission,
        public readonly ?AffiliateCommission $adjustment = null,
    ) {}
}
