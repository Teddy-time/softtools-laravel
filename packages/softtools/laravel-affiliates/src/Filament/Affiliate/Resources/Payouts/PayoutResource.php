<?php

namespace SoftTools\Affiliates\Filament\Affiliate\Resources\Payouts;

use BackedEnum;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use SoftTools\Affiliates\Filament\Admin\Resources\Payouts\Tables\PayoutsTable;
use SoftTools\Affiliates\Filament\Affiliate\Resources\Payouts\Pages\ListPayouts;
use SoftTools\Affiliates\Models\AffiliatePayout;
use SoftTools\Affiliates\Support\Money;

class PayoutResource extends Resource
{
    protected static ?string $model = AffiliatePayout::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBanknotes;

    protected static ?string $navigationLabel = 'Payouts';

    protected static ?int $navigationSort = 2;

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->where('affiliate_id', Filament::auth()->id());
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return PayoutsTable::configure($table, showAffiliate: false)
            ->emptyStateHeading('No payouts yet')
            ->emptyStateDescription('Owed commissions are paid out once they reach '
                .Money::format((int) config('affiliates.minimum_payout')).'.');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPayouts::route('/'),
        ];
    }
}
