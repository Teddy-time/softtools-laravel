<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Site identity
    |--------------------------------------------------------------------------
    |
    | Used for the <title> suffix, Open Graph site name, and structured data.
    | Canonical URLs are built from APP_URL, so production must set
    | APP_URL=https://www.softtools.dev.
    |
    */

    'site_name' => 'Softtools AI Folders',

    'publisher' => 'SoftTools',

    'default_description' => 'Softtools AI Folders is a free browser extension that organizes ChatGPT, Claude, and Gemini chats into folders, with saved prompts, title search, and backup.',

    'default_image' => '/images/og/ai-folders-og.jpg',

    'default_image_alt' => 'Softtools AI Folders: folders for ChatGPT, Claude, and Gemini chats',

    'theme_color' => '#17243A',

    // Language of the pages, e.g. en_US (html lang, og:locale, inLanguage).
    'locale' => env('SEO_LOCALE', 'en_US'),

    // Header, footer and Organization structured data.
    'logo' => '/images/logo.png',

    'favicon' => '/images/favicon.ico',

    'apple_touch_icon' => '/images/apple-touch-icon.png',

    /*
    |--------------------------------------------------------------------------
    | Indexing
    |--------------------------------------------------------------------------
    |
    | When a site is not indexable (staging, or a brand not launched yet) every
    | response gets an X-Robots-Tag: noindex header and robots.txt disallows
    | everything. Defaults to on in production only.
    |
    | Redirecting to the canonical host sends GET requests on another of the
    | site's own domains (e.g. example.com when APP_URL is www.example.com) to
    | the APP_URL host. Multi-site mode only; .htaccess handles single-site.
    |
    */

    'indexable' => in_array(env('SEO_INDEXABLE'), [null, ''], true)
        ? env('APP_ENV') === 'production'
        : (bool) env('SEO_INDEXABLE'),

    'redirect_to_canonical_host' => (bool) env('SEO_REDIRECT_TO_CANONICAL_HOST', true),

    'robots_disallow' => ['/checkout/', '/api/', '/polar/', '/paddle/'],

    /*
    |--------------------------------------------------------------------------
    | Sitemap pages
    |--------------------------------------------------------------------------
    |
    | Named routes listed in /sitemap.xml, in order. Routes that are not
    | registered or belong to a switched-off feature are left out. "view" is
    | the Blade view whose file date becomes the page's lastmod. Platform
    | landing pages (config/platforms.php) and blog posts are added after these.
    |
    */

    'sitemap' => [
        'pages' => [
            'home' => ['view' => 'pages.index', 'priority' => '1.0', 'changefreq' => 'weekly'],
            'features' => ['view' => 'pages.features', 'priority' => '0.9', 'changefreq' => 'monthly'],
            'pricing' => ['view' => 'pages.pricing', 'priority' => '0.9', 'changefreq' => 'monthly'],
            'download' => ['view' => 'pages.download', 'priority' => '0.8', 'changefreq' => 'monthly'],
            'faq' => ['view' => 'pages.faq', 'priority' => '0.7', 'changefreq' => 'monthly'],
            'reviews' => ['view' => 'pages.reviews', 'priority' => '0.6', 'changefreq' => 'monthly'],
            'contact' => ['view' => 'pages.contact', 'priority' => '0.5', 'changefreq' => 'yearly'],
            'privacy-policy' => ['view' => 'pages.privacy-policy', 'priority' => '0.3', 'changefreq' => 'yearly'],
            'terms-and-conditions' => ['view' => 'pages.terms-and-conditions', 'priority' => '0.3', 'changefreq' => 'yearly'],
            'refund-policy' => ['view' => 'pages.refund-policy', 'priority' => '0.3', 'changefreq' => 'yearly'],
            'affiliate-program' => ['view' => 'pages.affiliate-program', 'priority' => '0.4', 'changefreq' => 'monthly'],
        ],

        'platforms' => ['view' => 'pages.platform', 'priority' => '0.9', 'changefreq' => 'monthly'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Page overrides
    |--------------------------------------------------------------------------
    |
    | Per-site search titles, descriptions and social images for pages, keyed
    | by route name, e.g. ['pricing' => ['title' => '...', 'description' =>
    | '...', 'image' => '/images/og/pricing.jpg']]. They win over the page's
    | own @section values. Usually set per site in the admin.
    |
    */

    'pages' => [],

    /*
    |--------------------------------------------------------------------------
    | Plan offers for SoftwareApplication structured data
    |--------------------------------------------------------------------------
    |
    | Offers with a "plan" take their price from payments.plan_prices, the
    | same prices the pricing page shows.
    |
    */

    'offers' => [
        ['name' => 'Free', 'price' => '0', 'description' => 'Up to 3 folders, 1 sub-folder, 25 chats in folders, and 5 saved prompts.'],
        ['name' => 'Pro Monthly', 'plan' => 'monthly', 'description' => 'Unlimited folders, sub-folders, chats in folders, and prompts, billed monthly.'],
        ['name' => 'Pro Yearly', 'plan' => 'yearly', 'description' => 'Unlimited folders, sub-folders, chats in folders, and prompts, billed yearly.'],
        ['name' => 'Lifetime', 'plan' => 'lifetime', 'description' => 'All Pro features with a one-time payment.'],
    ],

    'currency' => 'USD',

    /*
    |--------------------------------------------------------------------------
    | Search engine verification
    |--------------------------------------------------------------------------
    |
    | Content values of the Google Search Console and Bing Webmaster Tools
    | verification meta tags. Leave empty to omit the tags.
    |
    */

    'google_site_verification' => env('GOOGLE_SITE_VERIFICATION'),

    'bing_site_verification' => env('BING_SITE_VERIFICATION'),

];
