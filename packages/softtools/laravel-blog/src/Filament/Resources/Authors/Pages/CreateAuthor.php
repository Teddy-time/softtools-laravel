<?php

namespace SoftTools\Blog\Filament\Resources\Authors\Pages;

use Filament\Resources\Pages\CreateRecord;
use SoftTools\Blog\Filament\Resources\Authors\AuthorResource;

class CreateAuthor extends CreateRecord
{
    protected static string $resource = AuthorResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
