<?php

namespace SoftTools\Blog;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use SoftTools\Blog\Models\Author;
use SoftTools\Blog\Models\Category;
use SoftTools\Blog\Models\Post;
use SoftTools\Blog\Models\Tag;

/**
 * Entry point for host apps: config helpers shared by the admin and the public pages.
 */
class Blog
{
    /**
     * @return class-string<Model>
     */
    public function userModel(): string
    {
        return config('blog.user_model')
            ?: config('auth.providers.users.model', 'App\\Models\\User');
    }

    public function disk(): string
    {
        return (string) config('blog.disk', 'public');
    }

    public function directory(string $sub = ''): string
    {
        return trim(config('blog.directory', 'blog').'/'.$sub, '/');
    }

    /**
     * Every indexable blog URL, for merging into a site's own sitemap.
     * Posts that are noindex or canonical to another URL are left out.
     *
     * @return Collection<int, array{loc: string, lastmod: ?string}>
     */
    public function sitemapUrls(): Collection
    {
        $posts = Post::query()
            ->published()
            ->where('noindex', false)
            ->with(['category', 'author', 'tags'])
            ->latest('published_at')
            ->get()
            ->filter(fn (Post $post) => blank($post->canonical_url) || $post->canonical_url === $post->url());

        $urls = collect([$this->entry(route('blog.index'), $posts)]);

        foreach ($posts as $post) {
            $urls->push($this->entry($post->url(), collect([$post])));
        }

        $archives = [
            [Category::query()->visible(), 'category_id'],
            [Author::query(), 'author_id'],
        ];

        foreach ($archives as [$query, $column]) {
            /** @var Builder $query */
            foreach ($query->whereIn('id', $posts->pluck($column)->filter()->unique())->get() as $model) {
                $urls->push($this->entry($model->url(), $posts->where($column, $model->id)));
            }
        }

        $tagIds = $posts->flatMap(fn (Post $post) => $post->tags->modelKeys())->unique();

        foreach (Tag::query()->whereIn('id', $tagIds)->get() as $tag) {
            $urls->push($this->entry($tag->url(), $posts->filter(fn (Post $post) => $post->tags->contains($tag))));
        }

        return $urls->values();
    }

    /**
     * @param  Collection<int, Post>  $posts
     * @return array{loc: string, lastmod: ?string}
     */
    protected function entry(string $url, Collection $posts): array
    {
        /** @var ?CarbonInterface $lastmod */
        $lastmod = $posts->map(fn (Post $post) => $post->updated_at?->max($post->published_at) ?? $post->published_at)->max();

        return ['loc' => $url, 'lastmod' => $lastmod?->toAtomString()];
    }
}
