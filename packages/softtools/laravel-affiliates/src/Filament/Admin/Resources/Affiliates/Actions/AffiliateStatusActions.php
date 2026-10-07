<?php

namespace SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\Actions;

use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use SoftTools\Affiliates\Enums\AffiliateStatus;
use SoftTools\Affiliates\Models\Affiliate;

/**
 * Approve / reject / suspend actions shared by the table and the view page.
 */
class AffiliateStatusActions
{
    /**
     * @return list<Action>
     */
    public static function make(): array
    {
        return [
            Action::make('approve')
                ->label(fn (Affiliate $record) => $record->status === AffiliateStatus::Pending ? 'Approve' : 'Reactivate')
                ->icon(Heroicon::OutlinedCheckCircle)
                ->color('success')
                ->requiresConfirmation()
                ->visible(fn (Affiliate $record) => $record->status !== AffiliateStatus::Approved)
                ->action(function (Affiliate $record) {
                    $record->approve();
                    Notification::make()->title("{$record->name} is approved")->success()->send();
                }),

            Action::make('reject')
                ->icon(Heroicon::OutlinedXCircle)
                ->color('gray')
                ->requiresConfirmation()
                ->visible(fn (Affiliate $record) => $record->status === AffiliateStatus::Pending)
                ->action(function (Affiliate $record) {
                    $record->reject();
                    Notification::make()->title("{$record->name} was rejected")->send();
                }),

            Action::make('suspend')
                ->icon(Heroicon::OutlinedNoSymbol)
                ->color('danger')
                ->requiresConfirmation()
                ->modalDescription('Suspended affiliates stop earning: their links stop tracking and renewals from their customers earn nothing until reactivated.')
                ->visible(fn (Affiliate $record) => $record->status === AffiliateStatus::Approved)
                ->action(function (Affiliate $record) {
                    $record->suspend();
                    Notification::make()->title("{$record->name} is suspended")->warning()->send();
                }),
        ];
    }
}
