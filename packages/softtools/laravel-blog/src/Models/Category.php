<?php

namespace SoftTools\Blog\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use SoftTools\Blog\Database\Factories\CategoryFactory;
use SoftTools\Blog\Models\Concerns\BelongsToSite;
use SoftTools\Blog\Models\Concerns\HasSlug;

/**
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property ?string $description
 * @property ?string $seo_title
 * @property ?string $seo_description
 * @property bool $is_visible
 */
class Category extends Model
{
    /** @use HasFactory<CategoryFactory> */
    use BelongsToSite, HasFactory, HasSlug;

    protected $table = 'blog_categories';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'is_visible' => 'boolean',
        ];
    }

    protected static function newFactory(): CategoryFactory
    {
        return CategoryFactory::new();
    }

    protected static function booted(): void
    {
        // Mirrors the nullOnDelete foreign key on databases that don't enforce it.
        static::deleting(fn (Category $category) => $category->posts()->update(['category_id' => null]));
    }

    protected function slugSource(): string
    {
        return 'name';
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_visible', true);
    }

    /**
     * The archive page, or null for hidden categories, which have none.
     */
    public function url(): ?string
    {
        return $this->is_visible ? route('blog.category', $this->slug) : null;
    }
}
