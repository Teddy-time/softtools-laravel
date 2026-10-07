<?php

namespace SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use SoftTools\Affiliates\Enums\CommissionStatus;
use SoftTools\Affiliates\Models\AffiliateCommission;

class CommissionsRelationManager extends RelationManager
{
    protected static string $relationship = 'commissions';

    public function isReadOnly(): bool
    {
        return true;
    }

    public function table(Table $table): Table
    {
        $money = fn (TextColumn $column) => $column->money(fn (AffiliateCommission $record) => $record->currency, divideBy: 100);

        return $table
            ->defaultSort('occurred_at', 'desc')
            ->columns([
                TextColumn::make('occurred_at')->label('Date')->dateTime()->sortable(),
                TextColumn::make('order_id')->label('Order')->searchable()->copyable()->limit(18),
                TextColumn::make('type')->badge(),
                TextColumn::make('referral.customer_email')->label('Customer')->limit(28),
                $money(TextColumn::make('sale_amount')->label('Sale')),
                TextColumn::make('rate_bp')->label('Rate')->formatStateUsing(fn (int $state) => ($state / 100).'%'),
                $money(TextColumn::make('commission_amount')->label('Commission'))->weight('bold'),
                TextColumn::make('status')->badge(),
                TextColumn::make('available_at')->label('Owed from')->date()->sortable(),
                TextColumn::make('payout_id')->label('Payout')->placeholder('-')->prefix('#'),
            ])
            ->filters([
                SelectFilter::make('status')->options(CommissionStatus::class),
            ]);
    }
}
