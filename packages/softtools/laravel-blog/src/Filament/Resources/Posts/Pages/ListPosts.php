<?php

namespace SoftTools\Blog\Filament\Resources\Posts\Pages;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;
use SoftTools\Blog\Enums\PostStatus;
use SoftTools\Blog\Filament\Resources\Posts\PostResource;
use SoftTools\Blog\Models\Post;

class ListPosts extends ListRecords
{
    protected static string $resource = PostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('New post'),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('All'),
            'published' => Tab::make(PostStatus::Published->getLabel())
                ->modifyQueryUsing(fn (Builder $query) => $query->published()),
            'scheduled' => Tab::make(PostStatus::Scheduled->getLabel())
                ->badge(fn () => Post::query()->scheduled()->count() ?: null)
                ->modifyQueryUsing(fn (Builder $query) => $query->scheduled()),
            'drafts' => Tab::make('Drafts')
                ->badge(fn () => Post::query()->drafts()->count() ?: null)
                ->modifyQueryUsing(fn (Builder $query) => $query->drafts()),
        ];
    }
}
