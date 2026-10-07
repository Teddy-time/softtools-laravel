<?php

namespace SoftTools\Affiliates\Filament\Admin\Resources\Payouts\Pages;

use Filament\Actions\Action;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;
use SoftTools\Affiliates\Filament\Admin\Resources\Payouts\PayoutResource;
use SoftTools\Affiliates\Models\AffiliatePayout;
use SoftTools\Affiliates\Support\Csv;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ListPayouts extends ListRecords
{
    protected static string $resource = PayoutResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('export')
                ->label('Export CSV')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('gray')
                ->action(fn () => static::csv()),
        ];
    }

    public static function csv(): StreamedResponse
    {
        $rows = AffiliatePayout::query()
            ->with('affiliate')
            ->orderByDesc('paid_at')
            ->lazy()
            ->map(fn (AffiliatePayout $payout) => [
                $payout->id,
                $payout->paid_at->toDateTimeString(),
                $payout->affiliate?->name,
                $payout->affiliate?->email,
                $payout->currency,
                Csv::amount($payout->amount),
                $payout->method,
                $payout->reference,
                $payout->notes,
            ]);

        return Csv::download(
            'affiliate-payouts-'.now()->format('Y-m-d').'.csv',
            ['Payout', 'Paid on', 'Affiliate', 'Email', 'Currency', 'Amount', 'Method', 'Reference', 'Notes'],
            $rows,
        );
    }
}
