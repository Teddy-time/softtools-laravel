<?php

namespace SoftTools\Blog\Filament\Forms;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Components\Section;

/**
 * Search-result title and description overrides, with the lengths Google
 * typically shows (about 60 and 160 characters).
 */
class SeoFields
{
    /**
     * @param  array<int, Component>  $extra
     */
    public static function section(array $extra = []): Section
    {
        return Section::make('Search engines')
            ->description('Optional. Leave blank to use the title and the excerpt or description.')
            ->collapsible()
            ->schema([
                TextInput::make('seo_title')
                    ->label('SEO title')
                    ->maxLength(255)
                    ->hint(fn (?string $state) => mb_strlen((string) $state).' / 60'),
                Textarea::make('seo_description')
                    ->label('Meta description')
                    ->rows(2)
                    ->maxLength(320)
                    ->hint(fn (?string $state) => mb_strlen((string) $state).' / 160'),
                ...$extra,
            ]);
    }
}
