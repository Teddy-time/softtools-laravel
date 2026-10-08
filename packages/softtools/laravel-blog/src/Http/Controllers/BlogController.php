<?php

namespace SoftTools\Blog\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;
use SoftTools\Blog\Filament\BlogPlugin;
use SoftTools\Blog\Models\Author;
use SoftTools\Blog\Models\Category;
use SoftTools\Blog\Models\Post;
use SoftTools\Blog\Models\Tag;
use SoftTools\Blog\Support\PageMeta;
use SoftTools\Blog\Support\StructuredData;

class BlogController extends Controller
{
    public function __construct(protected StructuredData $schema) {}

    public function index(Request $request): View
    {
        $title = (string) config('blog.index.title', 'Blog');
        $search = config('blog.search', true)
            ? Str::limit(Str::squish(str_replace(['%', '_', '\\'], ' ', (string) $request->query('q'))), 100, '')
            : '';

        if ($search !== '') {
            $posts = $this->paginate(Post::query()->forListing()->search($search));

            return $this->listing($posts, [
                'eyebrow' => $title,
                'heading' => __('blog::blog.search_results', ['query' => $search]),
                'search' => $search,
                'meta' => new PageMeta(
                    title: $this->paged(__('blog::blog.search_title', ['query' => $search]), $posts),
                    robots: 'noindex,follow',
                ),
            ]);
        }

        $posts = $this->paginate(Post::query()->forListing());
        $url = $this->pageUrl(route('blog.index'), $posts);
        $description = config('blog.index.description');

        return $this->listing($posts, [
            'heading' => $title,
            'intro' => $description,
            'meta' => new PageMeta(
                title: $this->paged($title, $posts),
                description: $description,
                canonical: $url,
                schema: $this->schema->blog($posts, $url, $description),
            ),
        ]);
    }

    public function category(string $slug): View
    {
        $category = Category::query()->visible()->where('slug', $slug)->firstOrFail();
        $posts = $this->paginate(Post::query()->forListing()->whereBelongsTo($category));
        $url = $this->pageUrl($category->url(), $posts);
        $description = $category->seo_description ?: $category->description;

        return $this->listing($posts, [
            'eyebrow' => __('blog::blog.category'),
            'heading' => $category->name,
            'intro' => $category->description,
            'meta' => new PageMeta(
                title: $this->paged($category->seo_title ?: $category->name, $posts),
                description: $description,
                canonical: $url,
                schema: $this->schema->collection($category->name, $url, $description),
            ),
        ]);
    }

    public function tag(string $slug): View
    {
        $tag = Tag::query()->where('slug', $slug)->firstOrFail();
        $posts = $this->paginate(Post::query()->forListing()->whereRelation('tags', 'blog_tags.id', $tag->id));
        $url = $this->pageUrl($tag->url(), $posts);
        $title = __('blog::blog.tag_title', ['name' => $tag->name]);
        $description = __('blog::blog.tag_description', ['name' => $tag->name]);

        return $this->listing($posts, [
            'eyebrow' => __('blog::blog.tag'),
            'heading' => '#'.$tag->name,
            'meta' => new PageMeta(
                title: $this->paged($title, $posts),
                description: $description,
                canonical: $url,
                schema: $this->schema->collection($title, $url, $description),
            ),
        ]);
    }

    public function author(string $slug): View
    {
        $author = Author::query()->where('slug', $slug)->firstOrFail();
        $posts = $this->paginate(Post::query()->forListing()->whereBelongsTo($author));
        $url = $this->pageUrl($author->url(), $posts);

        return $this->listing($posts, [
            'eyebrow' => __('blog::blog.author'),
            'heading' => $author->name,
            'author' => $author,
            'meta' => new PageMeta(
                title: $this->paged($author->name, $posts),
                description: $author->bio ? Str::limit($author->bio, 160) : null,
                canonical: $url,
                image: $author->avatarUrl(),
                type: 'profile',
                schema: $this->schema->profile($author, $url),
            ),
        ]);
    }

    public function show(string $slug): View
    {
        $post = Post::query()
            ->published()
            ->where('slug', $slug)
            ->with(['category', 'author', 'tags'])
            ->firstOrFail();

        $url = $post->canonical_url ?: $post->url();

        return view('blog::show', [
            'post' => $post,
            'related' => $post->related(),
            'meta' => new PageMeta(
                title: $post->seoTitle(),
                description: $post->seoDescription(),
                canonical: $url,
                image: $post->featuredImageUrl(),
                imageAlt: $post->featured_image_alt,
                type: 'article',
                robots: $post->noindex ? 'noindex,follow' : 'index,follow',
                publishedTime: $post->published_at->toAtomString(),
                modifiedTime: $post->updated_at?->max($post->published_at)->toAtomString(),
                section: $post->category?->name,
                tags: $post->tags->pluck('name')->all(),
                schema: $post->noindex ? [] : $this->schema->post($post, $url),
            ),
        ]);
    }

    /**
     * A draft or scheduled post, for whoever holds a signed preview link.
     */
    public function preview(string $post): View|RedirectResponse
    {
        $post = Post::query()->with(['category', 'author', 'tags'])->findOrFail($post);

        if ($post->isPublished()) {
            return redirect()->to($post->url());
        }

        return view('blog::show', [
            'post' => $post,
            'related' => $post->related(),
            'preview' => true,
            'editUrl' => BlogPlugin::editPostUrl($post),
            'meta' => new PageMeta(
                title: $post->seoTitle(),
                description: $post->seoDescription(),
                image: $post->featuredImageUrl(),
                imageAlt: $post->featured_image_alt,
                robots: 'noindex,nofollow',
            ),
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function listing(LengthAwarePaginator $posts, array $data): View
    {
        return view('blog::index', [
            'posts' => $posts,
            'eyebrow' => null,
            'intro' => null,
            'author' => null,
            'search' => '',
            ...$data,
        ]);
    }

    protected function paginate(Builder $query): LengthAwarePaginator
    {
        return $query
            ->with(['category', 'author'])
            ->paginate(max(1, (int) config('blog.per_page', 12)))
            ->withQueryString();
    }

    /**
     * Each page of a listing is its own canonical URL, so later pages stay indexable.
     */
    protected function pageUrl(string $url, LengthAwarePaginator $posts): string
    {
        return $posts->currentPage() > 1 ? $url.'?page='.$posts->currentPage() : $url;
    }

    protected function paged(string $title, LengthAwarePaginator $posts): string
    {
        return $posts->currentPage() > 1
            ? __('blog::blog.paged_title', ['title' => $title, 'page' => $posts->currentPage()])
            : $title;
    }
}
