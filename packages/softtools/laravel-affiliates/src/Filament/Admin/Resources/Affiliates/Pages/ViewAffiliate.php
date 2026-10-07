<?php

namespace SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\Pages;

use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\Actions\AffiliateStatusActions;
use SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\Actions\RecordPayoutAction;
use SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\AffiliateResource;

class ViewAffiliate extends ViewRecord
{
    protected static string $resource = AffiliateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            RecordPayoutAction::make(),
            ...AffiliateStatusActions::make(),
            EditAction::make(),
        ];
    }
}
