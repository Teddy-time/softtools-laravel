<?php

namespace SoftTools\Blog\Filament\Resources\Tags;

use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use SoftTools\Blog\Filament\Forms\SlugInput;
use SoftTools\Blog\Filament\Resources\Concerns\BelongsToBlog;
use SoftTools\Blog\Filament\Resources\Tags\Pages\ManageTags;
use SoftTools\Blog\Models\Tag;

class TagResource extends Resource
{
    use BelongsToBlog;

    protected static ?string $model = Tag::class;

    protected static ?string $slug = 'blog/tags';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components(SlugInput::make('name', 'Name'));
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->modifyQueryUsing(fn ($query) => $query->withCount('posts'))
            ->columns([
                TextColumn::make('name')
                    ->description(fn (Tag $record) => '/'.$record->slug)
                    ->searchable(['name', 'slug'])
                    ->sortable(),
                TextColumn::make('posts_count')
                    ->label('Posts')
                    ->numeric()
                    ->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageTags::route('/'),
        ];
    }
}
