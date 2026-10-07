<?php

namespace SoftTools\Affiliates\Events;

use Illuminate\Foundation\Events\Dispatchable;
use SoftTools\Affiliates\Models\Affiliate;

class AffiliateApproved
{
    use Dispatchable;

    public function __construct(
        public readonly Affiliate $affiliate,
    ) {}
}
