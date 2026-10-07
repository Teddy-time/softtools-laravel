<?php

namespace SoftTools\Affiliates\Filament\Admin\Resources\Payouts\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use SoftTools\Affiliates\Models\AffiliatePayout;

class PayoutsTable
{
    public static function configure(Table $table, bool $showAffiliate = true): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->withCount('commissions'))
            ->defaultSort('paid_at', 'desc')
            ->columns(array_values(array_filter([
                TextColumn::make('paid_at')->label('Paid on')->dateTime()->sortable(),
                $showAffiliate ? TextColumn::make('affiliate.name')->label('Affiliate')->searchable() : null,
                TextColumn::make('amount')
                    ->money(fn (AffiliatePayout $record) => $record->currency, divideBy: 100)
                    ->weight('bold')
                    ->sortable(),
                TextColumn::make('method')->badge()->color('gray')->placeholder('-'),
                TextColumn::make('reference')->placeholder('-')->copyable()->limit(24),
                TextColumn::make('commissions_count')->label('Commissions')->numeric(),
            ])));
    }
}
