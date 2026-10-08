<?php

namespace SoftTools\Blog\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use SoftTools\Blog\Filament\Forms\SeoFields;
use SoftTools\Blog\Filament\Forms\SlugInput;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Category')
                    ->columns(2)
                    ->schema([
                        ...SlugInput::make('name', 'Name'),
                        Textarea::make('description')
                            ->helperText('Shown at the top of the category page.')
                            ->rows(3)
                            ->columnSpanFull(),
                        Toggle::make('is_visible')
                            ->label('Visible on the site')
                            ->helperText('Hidden categories have no public page. Their posts stay published.')
                            ->default(true),
                    ]),
                SeoFields::section(),
            ]);
    }
}
