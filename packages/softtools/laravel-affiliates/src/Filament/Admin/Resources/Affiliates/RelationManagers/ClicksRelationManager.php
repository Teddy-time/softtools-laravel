<?php

namespace SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ClicksRelationManager extends RelationManager
{
    protected static string $relationship = 'clicks';

    public function isReadOnly(): bool
    {
        return true;
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('created_at')->label('Date')->dateTime()->sortable(),
                TextColumn::make('landing_url')->label('Landing page')->limit(60)->tooltip(fn ($state) => $state),
                TextColumn::make('referrer')->placeholder('Direct')->limit(50)->tooltip(fn ($state) => $state),
            ]);
    }
}
