<?php

namespace SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\Actions;

use Filament\Actions\Action;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Carbon;
use Illuminate\Support\Number;
use RuntimeException;
use SoftTools\Affiliates\Models\Affiliate;
use SoftTools\Affiliates\Payouts;

class RecordPayoutAction
{
    public static function make(): Action
    {
        return Action::make('recordPayout')
            ->label('Record payout')
            ->icon(Heroicon::OutlinedBanknotes)
            ->color('success')
            ->visible(fn (Affiliate $record) => static::positiveOwed($record) !== [])
            ->modalHeading(fn (Affiliate $record) => "Record payout to {$record->name}")
            ->modalDescription(fn (Affiliate $record) => 'Send the money first ('
                .($record->payout_method ? ucfirst($record->payout_method) : 'no method set')
                .': '.($record->payout_details ?: 'no payout details on file')
                .'), then record it here. All owed commissions in the chosen currency are marked paid.')
            ->schema(fn (Affiliate $record) => [
                Select::make('currency')
                    ->options(collect(static::positiveOwed($record))
                        ->mapWithKeys(fn (int $amount, string $currency) => [$currency => Number::currency($amount / 100, $currency)])
                        ->all())
                    ->default(array_key_first(static::positiveOwed($record)))
                    ->required()
                    ->selectablePlaceholder(false),
                TextInput::make('reference')
                    ->label('Transaction reference')
                    ->helperText('PayPal / Wise / bank transaction id')
                    ->maxLength(255),
                DateTimePicker::make('paid_at')
                    ->label('Paid on')
                    ->default(now())
                    ->required(),
                Textarea::make('notes')->rows(2),
            ])
            ->action(function (Affiliate $record, array $data) {
                try {
                    $payout = app(Payouts::class)->record(
                        $record,
                        $data['currency'],
                        reference: $data['reference'] ?? null,
                        notes: $data['notes'] ?? null,
                        paidAt: Carbon::parse($data['paid_at']),
                    );
                } catch (RuntimeException $e) {
                    Notification::make()->title($e->getMessage())->danger()->send();

                    return;
                }

                Notification::make()
                    ->title('Payout of '.Number::currency($payout->amount / 100, $payout->currency).' recorded')
                    ->success()
                    ->send();
            });
    }

    /**
     * @return array<string, int>
     */
    protected static function positiveOwed(Affiliate $affiliate): array
    {
        return array_filter(app(Payouts::class)->owedByCurrency($affiliate), fn (int $amount) => $amount > 0);
    }
}
