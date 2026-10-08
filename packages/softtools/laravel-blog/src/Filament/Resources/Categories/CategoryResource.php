<?php

namespace SoftTools\Blog\Filament\Resources\Categories;

use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use SoftTools\Blog\Filament\Resources\Categories\Pages\CreateCategory;
use SoftTools\Blog\Filament\Resources\Categories\Pages\EditCategory;
use SoftTools\Blog\Filament\Resources\Categories\Pages\ListCategories;
use SoftTools\Blog\Filament\Resources\Categories\Schemas\CategoryForm;
use SoftTools\Blog\Filament\Resources\Categories\Tables\CategoriesTable;
use SoftTools\Blog\Filament\Resources\Concerns\BelongsToBlog;
use SoftTools\Blog\Models\Category;

class CategoryResource extends Resource
{
    use BelongsToBlog;

    protected static ?string $model = Category::class;

    protected static ?string $slug = 'blog/categories';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFolder;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return CategoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CategoriesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCategories::route('/'),
            'create' => CreateCategory::route('/create'),
            'edit' => EditCategory::route('/{record}/edit'),
        ];
    }
}
