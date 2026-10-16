<?php

namespace SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use SoftTools\Affiliates\Enums\CommissionStatus;
use SoftTools\Affiliates\Models\Affiliate;

class AffiliateInfolist
{
    public static function configure(Schema $schema): Schema
    {
        $currency = (string) config('affiliates.currency', 'USD');

        return $schema
            ->components([
                Section::make('Balances')
                    ->columns(4)
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('pending')
                            ->label('Pending (in hold period)')
                            ->state(fn (Affiliate $record) => $record->totalFor(CommissionStatus::Pending))
                            ->money($currency, divideBy: 100),
                        TextEntry::make('owed')
                            ->label('Owed')
                            ->state(fn (Affiliate $record) => $record->totalFor(CommissionStatus::Approved))
                            ->money($currency, divideBy: 100)
                            ->weight('bold'),
                        TextEntry::make('paid')
                            ->label('Paid to date')
                            ->state(fn (Affiliate $record) => $record->totalFor(CommissionStatus::Paid))
                            ->money($currency, divideBy: 100),
                        TextEntry::make('clicks')
                            ->label('Clicks')
                            ->state(fn (Affiliate $record) => $record->clicks()->count()),
                    ]),

                Section::make('Affiliate')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('name'),
                        TextEntry::make('email')->copyable(),
                        TextEntry::make('status')->badge(),
                        TextEntry::make('referral_link')
                            ->state(fn (Affiliate $record) => $record->referralUrl())
                            ->copyable(),
                        TextEntry::make('website')->placeholder('-')->url(fn (?string $state) => $state)->openUrlInNewTab(),
                        TextEntry::make('audience_size')->label('Audience size')->placeholder('-'),
                        TextEntry::make('created_at')->label('Applied')->dateTime(),
                        TextEntry::make('approved_at')->dateTime()->placeholder('-'),
                        TextEntry::make('email_verified_at')->label('Email verified')->dateTime()->placeholder('Not yet'),
                        TextEntry::make('terms_accepted_at')->label('Accepted terms')->dateTime()->placeholder('-'),
                        TextEntry::make('social_links')
                            ->label('Social profiles')
                            ->placeholder('-')
                            ->columnSpanFull()
                            ->formatStateUsing(function (?array $state): string {
                                if ($state === null || $state === []) {
                                    return '-';
                                }

                                $lines = [];

                                foreach (Affiliate::SOCIAL_LINK_PLATFORMS as $key => [$label]) {
                                    if (! empty($state[$key])) {
                                        $lines[] = "{$label}: {$state[$key]}";
                                    }
                                }

                                return $lines === [] ? '-' : implode("\n", $lines);
                            })
                            ->listWithLineBreaks(),
                        TextEntry::make('promotion_plan')
                            ->label('How they plan to promote')
                            ->placeholder('-')
                            ->columnSpanFull(),
                    ]),

                Section::make('Deal')
                    ->schema([
                        TextEntry::make('deal')
                            ->hiddenLabel()
                            ->state(fn (Affiliate $record) => $record->dealSummary()),
                    ]),

                Section::make('Payout details')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('payout_method')->placeholder('Not provided'),
                        TextEntry::make('payout_details')->placeholder('Not provided'),
                    ]),

                Section::make('Internal notes')
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('admin_notes')->hiddenLabel()->placeholder('-'),
                    ]),
            ]);
    }
}
