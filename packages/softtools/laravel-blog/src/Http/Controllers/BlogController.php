<?php

namespace SoftTools\Blog\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;
use SoftTools\Blog\Models\Author;
use SoftTools\Blog\Models\Category;
use SoftTools\Blog\Models\Post;
use SoftTools\Blog\Models\Tag;
use SoftTools\Blog\Support\PageMeta;

class BlogController extends Controller
{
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

        return $this->listing($posts, [
            'heading' => $title,
            'intro' => config('blog.index.description'),
            'meta' => new PageMeta(
                title: $this->paged($title, $posts),
                description: config('blog.index.description'),
            ),
        ]);
    }

    public function category(string $slug): View
    {
        $category = Category::query()->visible()->where('slug', $slug)->firstOrFail();
        $posts = $this->paginate(Post::query()->forListing()->whereBelongsTo($category));

        return $this->listing($posts, [
            'eyebrow' => __('blog::blog.category'),
            'heading' => $category->name,
            'intro' => $category->description,
            'meta' => new PageMeta(
                title: $this->paged($category->seo_title ?: $category->name, $posts),
                description: $category->seo_description ?: $category->description,
            ),
        ]);
    }

    public function tag(string $slug): View
    {
        $tag = Tag::query()->where('slug', $slug)->firstOrFail();
        $posts = $this->paginate(Post::query()->forListing()->whereRelation('tags', 'blog_tags.id', $tag->id));

        return $this->listing($posts, [
            'eyebrow' => __('blog::blog.tag'),
            'heading' => '#'.$tag->name,
            'meta' => new PageMeta(
                title: $this->paged(__('blog::blog.tag_title', ['name' => $tag->name]), $posts),
                description: __('blog::blog.tag_description', ['name' => $tag->name]),
            ),
        ]);
    }

    public function author(string $slug): View
    {
        $author = Author::query()->where('slug', $slug)->firstOrFail();
        $posts = $this->paginate(Post::query()->forListing()->whereBelongsTo($author));

        return $this->listing($posts, [
            'eyebrow' => __('blog::blog.author'),
            'heading' => $author->name,
            'author' => $author,
            'meta' => new PageMeta(
                title: $this->paged($author->name, $posts),
                description: $author->bio ? Str::limit($author->bio, 160) : null,
                image: $author->avatarUrl(),
                type: 'profile',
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

        return view('blog::show', [
            'post' => $post,
            'related' => $post->related(),
            'meta' => new PageMeta(
                title: $post->seoTitle(),
                description: $post->seoDescription(),
                image: $post->featuredImageUrl(),
                imageAlt: $post->featured_image_alt,
                type: 'article',
                robots: $post->noindex ? 'noindex,follow' : 'index,follow',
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

    protected function paged(string $title, LengthAwarePaginator $posts): string
    {
        return $posts->currentPage() > 1
            ? __('blog::blog.paged_title', ['title' => $title, 'page' => $posts->currentPage()])
            : $title;
    }
}
