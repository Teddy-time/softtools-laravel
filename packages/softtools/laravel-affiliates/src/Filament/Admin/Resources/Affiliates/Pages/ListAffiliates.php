<?php

namespace SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\Pages;

use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Number;
use SoftTools\Affiliates\Enums\AffiliateStatus;
use SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\AffiliateResource;
use SoftTools\Affiliates\Models\Affiliate;
use SoftTools\Affiliates\Payouts;
use SoftTools\Affiliates\Support\Csv;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ListAffiliates extends ListRecords
{
    protected static string $resource = AffiliateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportOwed')
                ->label('Export owed CSV')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('gray')
                ->action(fn () => static::owedCsv()),
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        $minimum = (int) config('affiliates.minimum_payout', 0);

        return [
            'all' => Tab::make('All'),
            'pending' => Tab::make('Applications')
                ->badge(fn () => Affiliate::query()->where('status', AffiliateStatus::Pending)->count() ?: null)
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', AffiliateStatus::Pending)),
            'owed' => Tab::make('Ready to pay')
                ->badge(fn () => app(Payouts::class)->whereOwedAtLeast(Affiliate::query(), $minimum)->count() ?: null)
                ->modifyQueryUsing(fn (Builder $query) => app(Payouts::class)->whereOwedAtLeast($query, $minimum)),
            'approved' => Tab::make('Approved')
                ->modifyQueryUsing(fn (Builder $query) => $query->where('status', AffiliateStatus::Approved)),
        ];
    }

    /**
     * Everyone at or above the minimum payout, with the details needed to send money.
     */
    public static function owedCsv(): StreamedResponse
    {
        $payouts = app(Payouts::class);
        $minimum = (int) config('affiliates.minimum_payout', 0);

        $rows = $payouts->whereOwedAtLeast(Affiliate::query(), $minimum)
            ->orderBy('name')
            ->get()
            ->flatMap(fn (Affiliate $affiliate) => collect($payouts->owedByCurrency($affiliate))
                ->filter(fn (int $amount) => $amount >= max(1, $minimum))
                ->map(fn (int $amount, string $currency) => [
                    $affiliate->name,
                    $affiliate->email,
                    $affiliate->code,
                    $affiliate->payout_method,
                    $affiliate->payout_details,
                    $currency,
                    Csv::amount($amount),
                ])
                ->values());

        return Csv::download(
            'affiliates-owed-'.now()->format('Y-m-d').'.csv',
            ['Name', 'Email', 'Code', 'Payout method', 'Payout details', 'Currency', 'Owed'],
            $rows,
        );
    }

    public function getSubheading(): ?string
    {
        $minimum = (int) config('affiliates.minimum_payout', 0);

        return 'Commissions become owed '.config('affiliates.hold_days').' days after payment. "Ready to pay" lists balances of at least '
            .Number::currency($minimum / 100, (string) config('affiliates.currency', 'USD')).'.';
    }
}
