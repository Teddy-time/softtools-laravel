<?php

namespace SoftTools\Blog\Filament\Resources\Authors\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use SoftTools\Blog\Blog;

class AuthorsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->modifyQueryUsing(fn ($query) => $query->withCount('posts'))
            ->columns([
                ImageColumn::make('avatar')
                    ->disk(app(Blog::class)->disk())
                    ->circular(),
                TextColumn::make('name')
                    ->description(fn ($record) => $record->job_title)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('posts_count')
                    ->label('Posts')
                    ->numeric()
                    ->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
