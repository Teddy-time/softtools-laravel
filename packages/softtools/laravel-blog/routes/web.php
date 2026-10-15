<?php

use Illuminate\Support\Facades\Route;
use SoftTools\Blog\Http\Controllers\BlogController;
use SoftTools\Blog\Http\Controllers\FeedController;
use SoftTools\Blog\Http\Controllers\SitemapController;
use SoftTools\Blog\Http\Middleware\EnsureBlogIsEnabled;

Route::middleware([...(array) config('blog.routes.middleware', ['web']), EnsureBlogIsEnabled::class])
    ->prefix(config('blog.routes.prefix', 'blog'))
    ->name('blog.')
    ->group(function () {
        Route::get('/', [BlogController::class, 'index'])->name('index');

        if (config('blog.feed.enabled', true)) {
            Route::get('/feed.xml', FeedController::class)->name('feed');
        }

        if (config('blog.sitemap.enabled', true)) {
            Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
        }

        Route::get('/category/{slug}', [BlogController::class, 'category'])->name('category');
        Route::get('/tag/{slug}', [BlogController::class, 'tag'])->name('tag');
        Route::get('/author/{slug}', [BlogController::class, 'author'])->name('author');
        Route::get('/preview/{post}', [BlogController::class, 'preview'])->middleware('signed')->name('preview');

        // Keep last: it matches any slug.
        Route::get('/{slug}', [BlogController::class, 'show'])->name('show');
    });
