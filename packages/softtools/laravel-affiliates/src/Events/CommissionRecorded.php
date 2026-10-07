<?php

namespace SoftTools\Affiliates\Events;

use Illuminate\Foundation\Events\Dispatchable;
use SoftTools\Affiliates\Models\AffiliateCommission;

class CommissionRecorded
{
    use Dispatchable;

    public function __construct(
        public readonly AffiliateCommission $commission,
    ) {}
}
