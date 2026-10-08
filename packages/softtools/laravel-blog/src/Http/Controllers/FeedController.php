<?php

namespace SoftTools\Blog\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Routing\Controller;
use SoftTools\Blog\Models\Post;
use SoftTools\Blog\Support\Layout;

class FeedController extends Controller
{
    public function __invoke(Layout $layout): Response
    {
        $posts = Post::query()
            ->forListing()
            ->where('noindex', false)
            ->with(['category', 'author', 'tags'])
            ->limit(max(1, (int) config('blog.feed.limit', 20)))
            ->get();

        return response()
            ->view('blog::feed', [
                'posts' => $posts,
                'title' => config('blog.index.title', 'Blog').' | '.$layout->siteName(),
                'description' => config('blog.index.description') ?: config('blog.index.title', 'Blog'),
                'updated' => $posts->map(fn (Post $post) => $post->updated_at?->max($post->published_at))->max(),
            ])
            ->header('Content-Type', 'application/rss+xml; charset=UTF-8');
    }
}
