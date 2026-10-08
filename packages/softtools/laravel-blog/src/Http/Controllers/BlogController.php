<?php

namespace SoftTools\Blog\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Routing\Controller;
use SoftTools\Blog\Models\Post;
use SoftTools\Blog\Support\PageMeta;

class BlogController extends Controller
{
    public function index(): View
    {
        $posts = $this->paginate(Post::query()->forListing());

        $title = (string) config('blog.index.title', 'Blog');

        return view('blog::index', [
            'posts' => $posts,
            'heading' => $title,
            'intro' => config('blog.index.description'),
            'meta' => new PageMeta(
                title: $this->paged($title, $posts),
                description: config('blog.index.description'),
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

    protected function paginate($query): LengthAwarePaginator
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
