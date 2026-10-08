<?php

namespace SoftTools\Blog\Filament\Resources\Posts;

use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use SoftTools\Blog\Filament\Resources\Concerns\BelongsToBlog;
use SoftTools\Blog\Filament\Resources\Posts\Pages\CreatePost;
use SoftTools\Blog\Filament\Resources\Posts\Pages\EditPost;
use SoftTools\Blog\Filament\Resources\Posts\Pages\ListPosts;
use SoftTools\Blog\Filament\Resources\Posts\Schemas\PostForm;
use SoftTools\Blog\Filament\Resources\Posts\Tables\PostsTable;
use SoftTools\Blog\Models\Post;

class PostResource extends Resource
{
    use BelongsToBlog;

    protected static ?string $model = Post::class;

    protected static ?string $slug = 'blog/posts';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedNewspaper;

    protected static ?string $recordTitleAttribute = 'title';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return PostForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PostsTable::configure($table);
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['title', 'slug'];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPosts::route('/'),
            'create' => CreatePost::route('/create'),
            'edit' => EditPost::route('/{record}/edit'),
        ];
    }
}
