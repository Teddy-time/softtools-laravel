<?php

namespace SoftTools\Blog\Filament\Resources\Authors;

use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use SoftTools\Blog\Filament\Resources\Authors\Pages\CreateAuthor;
use SoftTools\Blog\Filament\Resources\Authors\Pages\EditAuthor;
use SoftTools\Blog\Filament\Resources\Authors\Pages\ListAuthors;
use SoftTools\Blog\Filament\Resources\Authors\Schemas\AuthorForm;
use SoftTools\Blog\Filament\Resources\Authors\Tables\AuthorsTable;
use SoftTools\Blog\Filament\Resources\Concerns\BelongsToBlog;
use SoftTools\Blog\Models\Author;

class AuthorResource extends Resource
{
    use BelongsToBlog;

    protected static ?string $model = Author::class;

    protected static ?string $slug = 'blog/authors';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserCircle;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return AuthorForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AuthorsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAuthors::route('/'),
            'create' => CreateAuthor::route('/create'),
            'edit' => EditAuthor::route('/{record}/edit'),
        ];
    }
}
