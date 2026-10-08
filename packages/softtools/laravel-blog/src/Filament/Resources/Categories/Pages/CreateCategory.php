<?php

namespace SoftTools\Blog\Filament\Resources\Categories\Pages;

use Filament\Resources\Pages\CreateRecord;
use SoftTools\Blog\Filament\Resources\Categories\CategoryResource;

class CreateCategory extends CreateRecord
{
    protected static string $resource = CategoryResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
