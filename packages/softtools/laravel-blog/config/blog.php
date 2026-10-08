<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Public routes
    |--------------------------------------------------------------------------
    |
    | The blog lives under this URL prefix (https://example.com/blog). Disable
    | the routes to run the blog headless and render posts from your own
    | controllers.
    |
    */

    'routes' => [
        'enabled' => true,
        'prefix' => env('BLOG_PREFIX', 'blog'),
        'middleware' => ['web'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Authors
    |--------------------------------------------------------------------------
    |
    | Blog authors can optionally be linked to a user account. Defaults to the
    | user model of the app's "users" auth provider.
    |
    */

    'user_model' => null,

    /*
    |--------------------------------------------------------------------------
    | Uploads
    |--------------------------------------------------------------------------
    |
    | Featured images and images inserted into posts are stored on this disk.
    | It must be publicly reachable ("php artisan storage:link" for "public").
    |
    */

    'disk' => env('BLOG_DISK', 'public'),

    'directory' => 'blog',

    /*
    |--------------------------------------------------------------------------
    | Listings
    |--------------------------------------------------------------------------
    */

    'per_page' => 12,

    // Order of posts on listing pages: published_at or updated_at, asc or desc.
    'sort' => [
        'column' => 'published_at',
        'direction' => 'desc',
    ],

];
