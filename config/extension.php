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
    'show_edge_store' => env('SHOW_EDGE_STORE', true),

    /*
    |--------------------------------------------------------------------------
    | Store / checkout gate while Google verifies the extension
    |--------------------------------------------------------------------------
    |
    | When true, Chrome Web Store badges and Free install CTAs show a
    | verification modal instead of opening the store.
    | Paid plan CTAs stay gated in live mode, but a sandbox-enabled default
    | payment provider still opens checkout so test purchases can be tested.
    | Set EXTENSION_UNDER_VERIFICATION=false once the listing is approved.
    |
    */

    'under_verification' => filter_var(
        env('EXTENSION_UNDER_VERIFICATION', true),
        FILTER_VALIDATE_BOOLEAN
    ),

    /*
    |--------------------------------------------------------------------------
    | License seats
    |--------------------------------------------------------------------------
    */

    'license_max_activations' => (int) env('LICENSE_MAX_ACTIVATIONS', 4),

    /*
    |--------------------------------------------------------------------------
    | Uninstall feedback reasons
    |--------------------------------------------------------------------------
    |
    | Machine keys stored on extension_installs.uninstall_reasons. Labels are
    | shown on the optional uninstall landing-page form.
    |
    */

    'uninstall_reasons' => [
        'not_useful' => 'Didn’t find it useful',
        'too_complicated' => 'Too complicated / hard to use',
        'missing_features' => 'Missing features I needed',
        'broke_site' => 'Broke or interfered with ChatGPT, Claude, or Gemini',
        'performance' => 'Slowed down my browser',
        'privacy' => 'Privacy concerns',
        'better_alternative' => 'Found a better alternative',
        'temporary' => 'Just trying it / temporary',
    ],

];
