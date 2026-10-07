<?php

namespace SoftTools\Affiliates\Events;

use Illuminate\Foundation\Events\Dispatchable;
use SoftTools\Affiliates\Models\AffiliatePayout;

class PayoutRecorded
{
    use Dispatchable;

    public function __construct(
        public readonly AffiliatePayout $payout,
    ) {}
}
