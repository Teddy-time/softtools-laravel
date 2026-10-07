<?php

namespace SoftTools\Affiliates\Filament\Affiliate\Widgets;

use Filament\Facades\Filament;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use SoftTools\Affiliates\Enums\CommissionStatus;
use SoftTools\Affiliates\Enums\CommissionType;
use SoftTools\Affiliates\Models\Affiliate;
use SoftTools\Affiliates\Support\Money;

class EarningsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        /** @var Affiliate $affiliate */
        $affiliate = Filament::auth()->user();
        $since = now()->subDays(30);

        $sales = $affiliate->commissions()
            ->where('type', CommissionType::Sale)
            ->where('status', '!=', CommissionStatus::Reversed);

        $lastPayout = $affiliate->payouts()->latest('paid_at')->first();

        return [
            Stat::make('Clicks (30 days)', number_format($affiliate->clicks()->where('created_at', '>=', $since)->count()))
                ->description(number_format($affiliate->clicks()->count()).' all time')
                ->icon(Heroicon::OutlinedCursorArrowRays),
            Stat::make('Customers referred', number_format($affiliate->referrals()->count()))
                ->description('Paying customers from your link')
                ->icon(Heroicon::OutlinedUsers),
            Stat::make('Sales', number_format((clone $sales)->count()))
                ->description(number_format((clone $sales)->where('occurred_at', '>=', $since)->count()).' in the last 30 days')
                ->icon(Heroicon::OutlinedShoppingCart),
            Stat::make('Pending', Money::formatTotals($affiliate->totalsByCurrency(CommissionStatus::Pending)))
                ->description('In the '.config('affiliates.hold_days').'-day refund window')
                ->icon(Heroicon::OutlinedClock)
                ->color('warning'),
            Stat::make('Owed to you', Money::formatTotals($affiliate->totalsByCurrency(CommissionStatus::Approved)))
                ->description('Paid out once it reaches '.Money::format((int) config('affiliates.minimum_payout')))
                ->icon(Heroicon::OutlinedBanknotes)
                ->color('success'),
            Stat::make('Paid', Money::formatTotals($affiliate->totalsByCurrency(CommissionStatus::Paid)))
                ->description($lastPayout ? 'Last payout '.$lastPayout->paid_at->toFormattedDateString() : 'No payouts yet')
                ->icon(Heroicon::OutlinedCheckCircle),
        ];
    }
}
