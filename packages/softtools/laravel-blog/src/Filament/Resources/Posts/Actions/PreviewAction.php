<?php

namespace SoftTools\Blog\Filament\Resources\Posts\Actions;

use Filament\Actions\Action;
use Filament\Support\Icons\Heroicon;
use SoftTools\Blog\Models\Post;

/**
 * Opens the post on the site: the live page once published, otherwise a
 * signed preview link that works without signing in.
 */
class PreviewAction
{
    public static function make(): Action
    {
        return Action::make('preview')
            ->label(fn (Post $record) => __($record->isPublished() ? 'blog::blog.preview.view' : 'blog::blog.preview.action'))
            ->icon(Heroicon::OutlinedEye)
            ->color('gray')
            ->url(fn (Post $record) => $record->isPublished() ? $record->url() : $record->previewUrl())
            ->openUrlInNewTab();
    }
}
