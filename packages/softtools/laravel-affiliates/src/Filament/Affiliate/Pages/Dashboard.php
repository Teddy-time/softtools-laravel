<?php

namespace SoftTools\Affiliates\Filament\Affiliate\Pages;

use Filament\Facades\Filament;
use Filament\Infolists\Components\TextEntry;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use SoftTools\Affiliates\Filament\Affiliate\Widgets\EarningsOverview;
use SoftTools\Affiliates\Filament\Affiliate\Widgets\PerformanceChart;
use SoftTools\Affiliates\Models\Affiliate;

class Dashboard extends BaseDashboard
{
    public function getWidgets(): array
    {
        return [
            EarningsOverview::class,
            PerformanceChart::class,
        ];
    }

    public function content(Schema $schema): Schema
    {
        /** @var Affiliate $affiliate */
        $affiliate = Filament::auth()->user();

        return $schema
            ->components([
                Section::make('Your referral link')
                    ->description('Share this link. Anyone who buys within '.config('affiliates.cookie.days').' days of clicking it earns you commission.')
                    ->icon(Heroicon::OutlinedLink)
                    ->columns(2)
                    ->schema([
                        TextEntry::make('referral_link')
                            ->hiddenLabel()
                            ->state($affiliate->referralUrl())
                            ->copyable()
                            ->copyMessage('Link copied')
                            ->icon(Heroicon::OutlinedClipboardDocument)
                            ->iconPosition('after')
                            ->weight('bold')
                            ->columnSpanFull(),
                        TextEntry::make('deal')
                            ->label('Your commission')
                            ->state($affiliate->dealSummary()),
                        TextEntry::make('code')
                            ->label('Referral code')
                            ->state($affiliate->code)
                            ->helperText('You can also link to any page by adding ?'.config('affiliates.query_parameter').'='.$affiliate->code.' to its address.'),
                    ]),
                $this->getWidgetsContentComponent(),
            ]);
    }
}
