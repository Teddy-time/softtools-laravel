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

    'site_name' => 'AI Folders',

    'publisher' => 'SoftTools',

    'default_description' => 'AI Folders is a free browser extension that organizes ChatGPT, Claude, and Gemini chats into folders, with saved prompts, title search, and backup.',

    'default_image' => '/images/og/ai-folders-og.jpg',

    'default_image_alt' => 'AI Folders: folders for ChatGPT, Claude, and Gemini chats',

    'theme_color' => '#17243A',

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
