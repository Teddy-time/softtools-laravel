<?php

namespace SoftTools\Affiliates\Filament\Admin\Resources\Payouts\RelationManagers;

use SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\RelationManagers\CommissionsRelationManager;

class PayoutCommissionsRelationManager extends CommissionsRelationManager
{
    protected static ?string $title = 'Commissions in this payout';
}
