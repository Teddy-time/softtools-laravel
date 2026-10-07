<?php

namespace SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\Pages;

use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;
use SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\AffiliateResource;

class EditAffiliate extends EditRecord
{
    protected static string $resource = AffiliateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('view', ['record' => $this->getRecord()]);
    }
}
