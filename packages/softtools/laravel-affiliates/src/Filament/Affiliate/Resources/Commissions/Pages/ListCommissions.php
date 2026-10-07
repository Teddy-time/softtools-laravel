<?php

namespace SoftTools\Affiliates\Filament\Affiliate\Resources\Commissions\Pages;

use Filament\Resources\Pages\ListRecords;
use Illuminate\Contracts\Support\Htmlable;
use SoftTools\Affiliates\Filament\Affiliate\Resources\Commissions\CommissionResource;

class ListCommissions extends ListRecords
{
    protected static string $resource = CommissionResource::class;

    public function getSubheading(): string|Htmlable|null
    {
        return 'Each sale is pending for '.config('affiliates.hold_days').' days in case of a refund, then it is owed to you until it is paid out.';
    }
}
