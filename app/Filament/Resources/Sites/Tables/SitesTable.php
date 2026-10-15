<?php

namespace App\Filament\Resources\Sites\Tables;

use App\Models\Site;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SitesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->with('domains'))
            ->defaultSort('created_at')
            ->columns([
                TextColumn::make('name')
                    ->description(fn (Site $record) => $record->isDefault() ? 'Default site' : null)
                    ->searchable(),
                TextColumn::make('id')
                    ->label('Site id')
                    ->searchable(),
                TextColumn::make('domains.domain')
                    ->label('Domains')
                    ->badge(),
                TextColumn::make('overrides')
                    ->label('Own settings')
                    ->state(fn (Site $record) => count($record->configOverrides()))
                    ->numeric(),
                TextColumn::make('theme')
                    ->placeholder('-'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->hidden(fn (Site $record) => $record->isDefault())
                    ->modalDescription('Its domains stop being served. Its licenses, blog posts and other records stay in the database but are no longer shown anywhere.'),
            ]);
    }
}
