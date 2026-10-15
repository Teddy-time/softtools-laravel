<?php

namespace App\Filament\Resources\Sites\Pages;

use App\Filament\Resources\Sites\Schemas\SiteSettings;
use App\Filament\Resources\Sites\SiteResource;
use App\Models\Site;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Arr;

/**
 * @property Site $record
 */
class EditSite extends EditRecord
{
    protected static string $resource = SiteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()->hidden(fn () => $this->record->isDefault()),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        return [...Arr::except($data, ['config', 'data']), ...SiteSettings::formState($this->record)];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['config'] = SiteSettings::toConfig($data, $this->record->configOverrides());

        return SiteSettings::withoutFormState($data);
    }
}
