<?php

return [

    /*
    |--------------------------------------------------------------------------
    | On/off switch
    |--------------------------------------------------------------------------
    |
    | Off by default, so a site built from a starter only gets a blog when it
    | asks for one. While off there are no public pages and no admin screens;
    | the tables and any posts in them are kept.
    |
    */

    'enabled' => (bool) env('BLOG_ENABLED', false),

    /*
    |--------------------------------------------------------------------------
    | Several sites in one app
    |--------------------------------------------------------------------------
    |
    | When one app serves several sites from one database, set this per
    | request to the current site's id (e.g. from your tenancy middleware):
    | each site then sees only its own posts, categories, tags and authors,
    | and slugs only need to be unique within a site. "enabled" and the
    | other settings here can be changed per request too. Leave null for a
    | single site.
    |
    */

    'site_id' => null,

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
    | Blog home page
    |--------------------------------------------------------------------------
    */

    'index' => [
        'title' => 'Blog',
        'description' => null,
    ],

    'site' => [
        // Defaults to config('app.name').
        'name' => null,

        // URL or path of the publisher logo used in structured data.
        'logo' => null,
    ],

    /*
    |--------------------------------------------------------------------------
    | Layout
    |--------------------------------------------------------------------------
    |
    | Leave "view" null to render blog pages in the package's own standalone
    | HTML layout. Or name your site's layout, e.g. "layouts.app", and say
    | which of its @yield sections receive the page title, description and
    | so on. Map a value to null when your layout has no section for it.
    |
    */

    'layout' => [
        'view' => null,

        // The section your layout @yields the page body from.
        'content_section' => 'content',

        // The stack in your layout's <head> (@stack('head')).
        'head_stack' => 'head',

        'sections' => [
            'title' => 'title',
            'description' => 'description',
            'canonical' => null,
            'image' => null,
            'image_alt' => null,
            'type' => null,
            'robots' => null,
        ],

        // "sections": your layout prints the SEO tags from the sections above.
        // "package": your layout has none, so the blog pushes its own description,
        // canonical, Open Graph and Twitter tags into the head stack.
        'meta' => 'sections',

        // The stack JSON-LD structured data is pushed to. Defaults to head_stack.
        'schema_stack' => null,

        // Optional partials rendered above and below the blog, e.g. your nav and footer.
        'header' => null,
        'footer' => null,
    ],

    /*
    |--------------------------------------------------------------------------
    | Theme
    |--------------------------------------------------------------------------
    |
    | Overrides for the CSS variables in resources/dist/blog.css, without the
    | "--blog-" prefix: accent, accent-contrast, text, heading, muted, border,
    | surface, radius, font, max-width, content-width, offset-top.
    |
    */

    'theme' => [
        // 'accent' => '#2563eb',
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

    // Show a search box on the index and accept ?q= searches.
    'search' => true,

    // Minutes a draft's preview link keeps working.
    'preview_expires' => 60 * 24 * 7,

    /*
    |--------------------------------------------------------------------------
    | Feed and sitemap
    |--------------------------------------------------------------------------
    |
    | An RSS feed at /blog/feed.xml and a sitemap at /blog/sitemap.xml. If
    | your site has its own sitemap, disable this one and merge in
    | app(\SoftTools\Blog\Blog::class)->sitemapUrls() instead.
    |
    */

    'feed' => [
        'enabled' => true,
        'limit' => 20,
    ],

    'sitemap' => [
        'enabled' => true,
    ],

    // Order of posts on listing pages: published_at or updated_at, asc or desc.
    'sort' => [
        'column' => 'published_at',
        'direction' => 'desc',
    ],

];
