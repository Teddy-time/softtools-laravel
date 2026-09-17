<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Browser extension store listings
    |--------------------------------------------------------------------------
    |
    | Set these after publishing. Until then, badges and CTAs use "#".
    |
    */

    'chrome_store_url' => env('CHROME_STORE_URL', '#'),
    'edge_store_url' => env('EDGE_STORE_URL', '#'),
    'show_edge_store' => env('SHOW_EDGE_STORE', false),

    /*
    |--------------------------------------------------------------------------
    | Store / checkout gate while Google verifies the extension
    |--------------------------------------------------------------------------
    |
    | When true, Chrome Web Store badges and Free install CTAs show a
    | verification modal instead of opening the store.
    | Paid plan CTAs stay gated in live mode, but PADDLE_SANDBOX=true still
    | opens Paddle overlay checkout so sandbox purchases can be tested.
    | Set EXTENSION_UNDER_VERIFICATION=false once the listing is approved.
    |
    */

    'under_verification' => filter_var(
        env('EXTENSION_UNDER_VERIFICATION', true),
        FILTER_VALIDATE_BOOLEAN
    ),

    /*
    |--------------------------------------------------------------------------
    | Pro checkout
    |--------------------------------------------------------------------------
    |
    | Gumroad, Paddle, or similar. Per-plan URLs fall back to pro_checkout_url,
    | then to the Chrome Web Store URL in pricing views.
    |
    */

    'pro_checkout_url' => env('PRO_CHECKOUT_URL', '#'),
    'pro_monthly_url' => env('PRO_MONTHLY_URL', '#'),
    'pro_yearly_url' => env('PRO_YEARLY_URL', '#'),
    'pro_lifetime_url' => env('PRO_LIFETIME_URL', '#'),

    /*
    |--------------------------------------------------------------------------
    | Paddle price IDs (AI Folders Pro)
    |--------------------------------------------------------------------------
    |
    | Sandbox/live price identifiers from the Paddle catalog. Used to open
    | guest overlay checkout on the pricing page.
    |
    */

    'paddle_price_pro_monthly' => env('PADDLE_PRICE_PRO_MONTHLY'),
    'paddle_price_pro_yearly' => env('PADDLE_PRICE_PRO_YEARLY'),
    'paddle_price_pro_lifetime' => env('PADDLE_PRICE_PRO_LIFETIME'),

    // Unlisted /livetest smoke charge — never use for public pricing CTAs
    'paddle_price_pro_test' => env('PADDLE_PRICE_PRO_TEST'),

    /*
    |--------------------------------------------------------------------------
    | License seats
    |--------------------------------------------------------------------------
    */

    'license_max_activations' => (int) env('LICENSE_MAX_ACTIVATIONS', 4),

];
