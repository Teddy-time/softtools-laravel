<?php

namespace SoftTools\Blog\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use SoftTools\Blog\Blog;
use SoftTools\Blog\Database\Factories\AuthorFactory;
use SoftTools\Blog\Models\Concerns\BelongsToSite;
use SoftTools\Blog\Models\Concerns\HasSlug;

/**
 * @property int $id
 * @property ?int $user_id
 * @property string $name
 * @property string $slug
 * @property ?string $email
 * @property ?string $job_title
 * @property ?string $bio
 * @property ?string $avatar
 * @property ?string $website
 * @property ?array<string, string> $social
 */
class Author extends Model
{
    /** @use HasFactory<AuthorFactory> */
    use BelongsToSite, HasFactory, HasSlug;

    /**
     * Profiles an author can link to, used for the admin form and schema.org "sameAs".
     */
    public const SOCIAL_NETWORKS = [
        'x' => 'X (Twitter)',
        'linkedin' => 'LinkedIn',
        'github' => 'GitHub',
        'youtube' => 'YouTube',
        'mastodon' => 'Mastodon',
        'bluesky' => 'Bluesky',
    ];

    protected $table = 'blog_authors';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'social' => 'array',
        ];
    }

    protected static function newFactory(): AuthorFactory
    {
        return AuthorFactory::new();
    }

    protected static function booted(): void
    {
        // Mirrors the nullOnDelete foreign key on databases that don't enforce it.
        static::deleting(fn (Author $author) => $author->posts()->update(['author_id' => null]));
    }

    protected function slugSource(): string
    {
        return 'name';
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(app(Blog::class)->userModel(), 'user_id');
    }

    public function url(): string
    {
        return route('blog.author', $this->slug);
    }

    public function avatarUrl(): ?string
    {
        return Post::publicUrl($this->avatar);
    }

    /**
     * Website and social profile URLs.
     *
     * @return list<string>
     */
    public function profileUrls(): array
    {
        return array_values(array_filter(
            [$this->website, ...array_values((array) $this->social)],
            fn ($url) => is_string($url) && str_starts_with($url, 'http'),
        ));
    }
}
