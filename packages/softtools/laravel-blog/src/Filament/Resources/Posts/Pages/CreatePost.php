<?php

namespace SoftTools\Blog\Filament\Resources\Posts\Pages;

use Filament\Resources\Pages\CreateRecord;
use SoftTools\Blog\Filament\Resources\Posts\PostResource;

class CreatePost extends CreateRecord
{
    protected static string $resource = PostResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('edit', ['record' => $this->getRecord()]);
    }
}
