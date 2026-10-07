<?php

namespace SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\RelationManagers;

use Filament\Actions\ViewAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;
use SoftTools\Affiliates\Filament\Admin\Resources\Payouts\PayoutResource;
use SoftTools\Affiliates\Filament\Admin\Resources\Payouts\Tables\PayoutsTable;
use SoftTools\Affiliates\Models\AffiliatePayout;

class PayoutsRelationManager extends RelationManager
{
    protected static string $relationship = 'payouts';

    public function isReadOnly(): bool
    {
        return true;
    }

    public function table(Table $table): Table
    {
        return PayoutsTable::configure($table, showAffiliate: false)
            ->recordActions([
                ViewAction::make()->url(fn (AffiliatePayout $record) => PayoutResource::getUrl('view', ['record' => $record])),
            ]);
    }
}
