<?php

use Illuminate\Support\Facades\Route;
use SoftTools\Blog\Http\Controllers\BlogController;

Route::middleware(config('blog.routes.middleware', ['web']))
    ->prefix(config('blog.routes.prefix', 'blog'))
    ->name('blog.')
    ->group(function () {
        Route::get('/', [BlogController::class, 'index'])->name('index');

        // Keep last: it matches any slug.
        Route::get('/{slug}', [BlogController::class, 'show'])->name('show');
    });
