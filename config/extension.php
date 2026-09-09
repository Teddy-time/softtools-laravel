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

];
