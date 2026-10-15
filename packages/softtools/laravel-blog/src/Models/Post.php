<?php

namespace SoftTools\Blog\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use SoftTools\Blog\Blog;
use SoftTools\Blog\Database\Factories\PostFactory;
use SoftTools\Blog\Enums\PostStatus;
use SoftTools\Blog\Models\Concerns\BelongsToSite;
use SoftTools\Blog\Models\Concerns\HasSlug;
use SoftTools\Blog\Support\Markdown;

/**
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property ?string $excerpt
 * @property ?string $body
 * @property ?string $featured_image
 * @property ?string $featured_image_alt
 * @property ?Carbon $published_at
 * @property ?string $seo_title
 * @property ?string $seo_description
 * @property ?string $canonical_url
 * @property bool $noindex
 * @property ?array<int, array{question: string, answer: string}> $faq
 * @property-read ?Category $category
 * @property-read ?Author $author
 * @property-read Collection<int, Tag> $tags
 */
class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use BelongsToSite, HasFactory, HasSlug;

    public const WORDS_PER_MINUTE = 200;

    protected $table = 'blog_posts';

    protected $guarded = ['id'];

    /** @var array{0: string, 1: string}|null Body and its rendered HTML. */
    private ?array $rendered = null;

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'noindex' => 'boolean',
            'faq' => 'array',
        ];
    }

    protected static function newFactory(): PostFactory
    {
        return PostFactory::new();
    }

    protected static function booted(): void
    {
        // Mirrors the cascading pivot foreign key on databases that don't enforce it.
        static::deleting(fn (Post $post) => $post->tags()->detach());
    }

    protected function slugSource(): string
    {
        return 'title';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(Author::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'blog_post_tag', 'post_id', 'tag_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->whereNotNull('published_at')->where('published_at', '<=', now());
    }

    public function scopeDrafts(Builder $query): Builder
    {
        return $query->whereNull('published_at');
    }

    public function scopeScheduled(Builder $query): Builder
    {
        return $query->where('published_at', '>', now());
    }

    /**
     * Published posts in the configured listing order.
     */
    public function scopeForListing(Builder $query): Builder
    {
        $column = in_array(config('blog.sort.column'), ['published_at', 'updated_at'], true) ? config('blog.sort.column') : 'published_at';
        $direction = config('blog.sort.direction') === 'asc' ? 'asc' : 'desc';

        return $query->published()->orderBy($column, $direction)->orderBy('id', $direction);
    }

    /**
     * Posts whose title, excerpt or body contain every word of the search.
     */
    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        // LIKE wildcards are dropped: escaping them isn't portable across database drivers.
        $words = array_slice(array_filter(preg_split('/\s+/', str_replace(['%', '_', '\\'], ' ', (string) $search)) ?: []), 0, 8);

        foreach ($words as $word) {
            $query->where(fn (Builder $q) => $q
                ->where('title', 'like', "%{$word}%")
                ->orWhere('excerpt', 'like', "%{$word}%")
                ->orWhere('body', 'like', "%{$word}%"));
        }

        return $query;
    }

    public function url(): string
    {
        return route('blog.show', $this->slug);
    }

    /**
     * A link that shows the post before it is published, to anyone who has it,
     * until it expires.
     */
    public function previewUrl(?int $minutes = null): string
    {
        $minutes ??= max(1, (int) config('blog.preview_expires', 60 * 24 * 7));

        return URL::temporarySignedRoute('blog.preview', now()->addMinutes($minutes), ['post' => $this->getKey()]);
    }

    public function status(): PostStatus
    {
        return match (true) {
            $this->published_at === null => PostStatus::Draft,
            $this->published_at->isFuture() => PostStatus::Scheduled,
            default => PostStatus::Published,
        };
    }

    public function isPublished(): bool
    {
        return $this->status() === PostStatus::Published;
    }

    public function html(): string
    {
        $body = (string) $this->body;

        if ($this->rendered === null || $this->rendered[0] !== $body) {
            $this->rendered = [$body, app(Markdown::class)->toHtml($body)];
        }

        return $this->rendered[1];
    }

    /**
     * @return list<array{level: int, id: string, text: string}>
     */
    public function tableOfContents(): array
    {
        return app(Markdown::class)->headings($this->html());
    }

    public function readingTime(): int
    {
        $words = str_word_count(strip_tags($this->html()));

        return max(1, (int) ceil($words / self::WORDS_PER_MINUTE));
    }

    /**
     * The excerpt, or the start of the post when no excerpt was written.
     */
    public function summary(int $length = 160): string
    {
        $text = $this->excerpt ?: strip_tags($this->html());

        return Str::limit(trim((string) preg_replace('/\s+/', ' ', $text)), $length);
    }

    public function seoTitle(): string
    {
        return $this->seo_title ?: $this->title;
    }

    public function seoDescription(): string
    {
        return $this->seo_description ?: $this->summary();
    }

    public function featuredImageUrl(): ?string
    {
        return static::publicUrl($this->featured_image);
    }

    /**
     * @return list<array{question: string, answer: string}>
     */
    public function faqItems(): array
    {
        return array_values(array_filter(
            (array) $this->faq,
            fn ($item) => is_array($item) && filled($item['question'] ?? null) && filled($item['answer'] ?? null),
        ));
    }

    /**
     * Published posts sharing this post's category or tags, newest first.
     *
     * @return Collection<int, Post>
     */
    public function related(int $limit = 3): Collection
    {
        $tagIds = $this->tags()->pluck('blog_tags.id');

        if ($this->category_id === null && $tagIds->isEmpty()) {
            return new Collection;
        }

        return static::query()
            ->published()
            ->whereKeyNot($this->getKey())
            ->where(fn (Builder $query) => $query
                ->when($this->category_id, fn (Builder $q) => $q->orWhere('category_id', $this->category_id))
                ->when($tagIds->isNotEmpty(), fn (Builder $q) => $q->orWhereHas('tags', fn (Builder $t) => $t->whereIn('blog_tags.id', $tagIds))))
            ->latest('published_at')
            ->limit($limit)
            ->get();
    }

    public static function publicUrl(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '/'])) {
            return $path;
        }

        return Storage::disk(app(Blog::class)->disk())->url($path);
    }
}
