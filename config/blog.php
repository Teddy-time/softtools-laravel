<?php

return [

    /*
    |--------------------------------------------------------------------------
    | On/off switch
    |--------------------------------------------------------------------------
    |
    | Off unless BLOG_ENABLED=true. While off there are no public pages and no
    | admin screens; the tables and any posts in them are kept.
    |
    */

    'enabled' => (bool) env('BLOG_ENABLED', false),

    // Set per request to the site being served (App\Tenancy\ApplySiteConfig);
    // the default site outside requests. Any key here can be overridden per
    // site with php artisan site:config, e.g. blog.enabled or blog.site.name.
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
        'description' => 'Guides and tips for organizing ChatGPT, Claude, and Gemini chats, prompts, and research with Softtools AI Folders.',
    ],

    'site' => [
        // Defaults to config('app.name').
        'name' => 'Softtools AI Folders',

        // URL or path of the publisher logo used in structured data.
        'logo' => '/images/logo.png',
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
        'view' => 'layouts.base',

        // The section your layout @yields the page body from.
        'content_section' => 'content',

        // The stack in your layout's <head> (@stack('head')).
        'head_stack' => 'head',

        'sections' => [
            'title' => 'title',
            'description' => 'meta_description',
            'canonical' => 'canonical',
            'image' => 'og_image',
            'image_alt' => 'og_image_alt',
            'type' => 'og_type',
            'robots' => 'robots',
        ],

        // "sections": your layout prints the SEO tags from the sections above.
        // "package": your layout has none, so the blog pushes its own description,
        // canonical, Open Graph and Twitter tags into the head stack.
        'meta' => 'sections',

        // The stack JSON-LD structured data is pushed to. Defaults to head_stack.
        'schema_stack' => 'structured-data',

        // Optional partials rendered above and below the blog, e.g. your nav and footer.
        'header' => 'partials.nav-dark',
        'footer' => 'partials.footer',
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
        'accent' => '#5d87ff',
        'heading' => '#212121',
        'muted' => '#707070',
        // Clears the fixed navbar.
        'offset-top' => '8rem',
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

    // Merged into the site's /sitemap.xml by App\Http\Controllers\SitemapController.
    'sitemap' => [
        'enabled' => false,
    ],

    // Order of posts on listing pages: published_at or updated_at, asc or desc.
    'sort' => [
        'column' => 'published_at',
        'direction' => 'desc',
    ],

];
