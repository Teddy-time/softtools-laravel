<?php

namespace SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use SoftTools\Affiliates\Enums\CommissionModel;
use SoftTools\Affiliates\Models\AffiliateReferral;

class ReferralsRelationManager extends RelationManager
{
    protected static string $relationship = 'referrals';

    protected static ?string $title = 'Customers';

    public function isReadOnly(): bool
    {
        return true;
    }

    public function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->withCount('commissions'))
            ->defaultSort('first_paid_at', 'desc')
            ->columns([
                TextColumn::make('customer_email')->label('Customer')->searchable(),
                TextColumn::make('provider')->badge()->color('gray'),
                TextColumn::make('subscription_id')->label('Subscription')->placeholder('One-time')->limit(18),
                TextColumn::make('deal')
                    ->label('Deal (locked in)')
                    ->state(fn (AffiliateReferral $record) => CommissionModel::summary($record->model, $record->rate_bp, $record->recurring_months)),
                TextColumn::make('first_paid_at')->label('First paid')->date()->sortable(),
                TextColumn::make('commissions_count')->label('Commissions')->numeric(),
            ]);
    }
}
