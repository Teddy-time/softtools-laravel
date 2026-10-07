<?php

namespace SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\Pages;

use Filament\Resources\Pages\CreateRecord;
use SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\AffiliateResource;

class CreateAffiliate extends CreateRecord
{
    protected static string $resource = AffiliateResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('view', ['record' => $this->getRecord()]);
    }
}
