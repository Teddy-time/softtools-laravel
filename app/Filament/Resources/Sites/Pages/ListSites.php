<?php

namespace App\Filament\Resources\Sites\Pages;

use App\Filament\Resources\Sites\SiteResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSites extends ListRecords
{
    protected static string $resource = SiteResource::class;

    public function getSubheading(): ?string
    {
        return config('sites.enabled')
            ? 'Multi-site mode is on: each domain is served as its site.'
            : 'Multi-site mode is off (TENANCY_ENABLED=false): every domain is served as the default site. Sites added here are served once it is switched on.';
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
