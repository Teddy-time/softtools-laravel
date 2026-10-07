<?php

namespace SoftTools\Affiliates\Filament\Affiliate\Resources\Commissions;

use BackedEnum;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use SoftTools\Affiliates\Enums\CommissionStatus;
use SoftTools\Affiliates\Filament\Affiliate\Resources\Commissions\Pages\ListCommissions;
use SoftTools\Affiliates\Models\AffiliateCommission;

class CommissionResource extends Resource
{
    protected static ?string $model = AffiliateCommission::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCurrencyDollar;

    protected static ?string $navigationLabel = 'Commissions';

    protected static ?int $navigationSort = 1;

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
        $money = fn (TextColumn $column) => $column->money(fn (AffiliateCommission $record) => $record->currency, divideBy: 100);

        return $table
            ->defaultSort('occurred_at', 'desc')
            ->emptyStateHeading('No commissions yet')
            ->emptyStateDescription('Commissions appear here as soon as someone buys through your link.')
            ->columns([
                TextColumn::make('occurred_at')->label('Date')->date()->sortable(),
                TextColumn::make('referral_id')->label('Customer')->prefix('#')->placeholder('-'),
                TextColumn::make('type')->badge(),
                $money(TextColumn::make('sale_amount')->label('Sale')),
                TextColumn::make('rate_bp')->label('Rate')->formatStateUsing(fn (int $state) => ($state / 100).'%'),
                $money(TextColumn::make('commission_amount')->label('Commission'))->weight('bold'),
                TextColumn::make('status')->badge(),
                TextColumn::make('available_at')->label('Owed from')->date()->sortable(),
                TextColumn::make('paid_at')->label('Paid on')->date()->placeholder('-'),
            ])
            ->filters([
                SelectFilter::make('status')->options(CommissionStatus::class),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCommissions::route('/'),
        ];
    }
}
