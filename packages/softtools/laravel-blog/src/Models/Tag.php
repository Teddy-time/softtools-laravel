<?php

namespace SoftTools\Blog\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use SoftTools\Blog\Database\Factories\TagFactory;
use SoftTools\Blog\Models\Concerns\BelongsToSite;
use SoftTools\Blog\Models\Concerns\HasSlug;

/**
 * @property int $id
 * @property string $name
 * @property string $slug
 */
class Tag extends Model
{
    /** @use HasFactory<TagFactory> */
    use BelongsToSite, HasFactory, HasSlug;

    protected $table = 'blog_tags';

    protected $guarded = ['id'];

    protected static function newFactory(): TagFactory
    {
        return TagFactory::new();
    }

    protected static function booted(): void
    {
        // Mirrors the cascading pivot foreign key on databases that don't enforce it.
        static::deleting(fn (Tag $tag) => $tag->posts()->detach());
    }

    protected function slugSource(): string
    {
        return 'name';
    }

    public function posts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class, 'blog_post_tag', 'tag_id', 'post_id');
    }

    public function url(): string
    {
        return route('blog.tag', $this->slug);
    }
}
