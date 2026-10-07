<?php

namespace SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\Tables;

use Filament\Actions\ActionGroup;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use SoftTools\Affiliates\Enums\AffiliateStatus;
use SoftTools\Affiliates\Enums\CommissionStatus;
use SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\Actions\AffiliateStatusActions;
use SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\Actions\RecordPayoutAction;
use SoftTools\Affiliates\Models\Affiliate;

class AffiliatesTable
{
    public static function configure(Table $table): Table
    {
        $currency = (string) config('affiliates.currency', 'USD');

        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query
                ->withCount(['clicks', 'referrals'])
                ->withSum(['commissions as pending_total' => fn (Builder $q) => $q->where('status', CommissionStatus::Pending)], 'commission_amount')
                ->withSum(['commissions as owed_total' => fn (Builder $q) => $q->where('status', CommissionStatus::Approved)->whereNull('payout_id')], 'commission_amount')
                ->withSum(['commissions as paid_total' => fn (Builder $q) => $q->where('status', CommissionStatus::Paid)], 'commission_amount'))
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('name')
                    ->description(fn (Affiliate $record) => $record->email)
                    ->searchable(['name', 'email']),
                TextColumn::make('code')
                    ->copyable()
                    ->copyableState(fn (Affiliate $record) => $record->referralUrl())
                    ->tooltip('Click to copy the referral link')
                    ->searchable(),
                TextColumn::make('status')
                    ->badge()
                    ->sortable(),
                TextColumn::make('deal')
                    ->state(fn (Affiliate $record) => $record->dealSummary()),
                TextColumn::make('clicks_count')
                    ->label('Clicks')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('referrals_count')
                    ->label('Customers')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('pending_total')
                    ->label('Pending')
                    ->money($currency, divideBy: 100)
                    ->sortable(),
                TextColumn::make('owed_total')
                    ->label('Owed')
                    ->money($currency, divideBy: 100)
                    ->sortable(),
                TextColumn::make('paid_total')
                    ->label('Paid')
                    ->money($currency, divideBy: 100)
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->label('Joined')
                    ->date()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(AffiliateStatus::class),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                ActionGroup::make([
                    RecordPayoutAction::make(),
                    ...AffiliateStatusActions::make(),
                ]),
            ]);
    }
}
