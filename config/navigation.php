<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Header and footer menus
    |--------------------------------------------------------------------------
    |
    | Rendered by partials/nav-dark and partials/footer (App\Support\Navigation).
    | A link has a "label" and either a "route" (named route, optional
    | "params") or a "url" (a path or a full URL). Links to routes that are
    | not registered, or that belong to a switched-off feature (blog,
    | affiliates), are left out. Each site can replace any of these lists in
    | the admin (Sites > Navigation).
    |
    */

    'header' => [
        ['label' => 'Home', 'route' => 'home'],
        ['label' => 'Features', 'route' => 'features'],
        ['label' => 'Pricing', 'route' => 'pricing'],
        ['label' => 'Reviews', 'route' => 'reviews'],
        ['label' => 'FAQ', 'route' => 'faq'],
        ['label' => 'Blog', 'route' => 'blog.index'],
        ['label' => 'Contact', 'route' => 'contact'],
    ],

    // The button at the end of the header. "download": true downloads the file
    // under its own name, a string downloads it under that name. false hides it.
    'cta' => [
        'label' => 'Get The Manual',
        'url' => '/docs/AI-Folders-Manual.pdf',
        'download' => 'AI-Folders-Manual.pdf',
    ],

    'tagline' => 'Organize ChatGPT, Gemini, and Claude conversations into folders — without leaving the sites you already use.',

    // Footer link columns. "source" => "platforms" lists config('platforms').
    'footer' => [
        [
            'title' => 'Product',
            'links' => [
                ['label' => 'Features', 'route' => 'features'],
                ['label' => 'Pricing', 'route' => 'pricing'],
                ['label' => 'Reviews', 'route' => 'reviews'],
                ['label' => 'Download', 'route' => 'download'],
                ['label' => 'FAQ', 'route' => 'faq'],
                ['label' => 'Blog', 'route' => 'blog.index'],
                ['label' => 'Affiliates', 'route' => 'affiliate-program'],
            ],
        ],
        ['title' => 'Platforms', 'source' => 'platforms'],
        [
            'title' => 'Legal',
            'links' => [
                ['label' => 'Privacy Policy', 'route' => 'privacy-policy'],
                ['label' => 'Terms & Conditions', 'route' => 'terms-and-conditions'],
                ['label' => 'Refund Policy', 'route' => 'refund-policy'],
            ],
        ],
    ],

];
