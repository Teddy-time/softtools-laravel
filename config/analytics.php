<?php

use App\Analytics\Providers\Reddit\RedditTracker;

return [

    /*
    |--------------------------------------------------------------------------
    | Adding a new advertising platform
    |--------------------------------------------------------------------------
    |
    | Business code (payment webhooks, controllers) never references a platform.
    | It dispatches App\Payments\Events\PurchaseCompleted or calls
    | App\Analytics\AnalyticsManager, which fans out to every enabled driver.
    |
    | 1. Config: add a section under 'platforms' below and document the env keys
    |    in .env.example. 'driver' must implement
    |    App\Analytics\Contracts\ConversionTracker.
    | 2. Driver: create App\Analytics\Providers\{Name}\{Name}Tracker (extend
    |    AbstractTracker). Map App\Analytics\Enums\EventType to the platform's
    |    event names and hash user data with App\Analytics\Support\Hasher.
    | 3. Pixel: create resources/views/analytics/pixels/{name}.blade.php that
    |    loads the base script and calls SoftTrack.register('{name}', {...}).
    | 4. Click IDs / cookies: set 'click_id_param' (e.g. fbclid, gclid, ttclid)
    |    and 'cookies' (e.g. ['fbp' => '_fbp']). Listed cookies are excluded
    |    from Laravel cookie encryption automatically (bootstrap/app.php).
    | 5. Enable: set {NAME}_ADS_ENABLED=true plus the credentials.
    |
    */

    'enabled' => env('ANALYTICS_ENABLED', true),

    /*
    | Queue connection for server-side events. When null and the default queue
    | is "sync" (shared hosting, no worker), events run after the HTTP response
    | is sent so webhooks never wait on ad platform APIs.
    */
    'queue' => env('ANALYTICS_QUEUE_CONNECTION'),

    /*
    | When required, client pixels only fire after the visitor accepts (cookie
    | below set to "1" or window.SoftTrackConsent = true) and server events are
    | only sent for checkouts recorded with consent.
    */
    'consent' => [
        'required' => env('ANALYTICS_CONSENT_REQUIRED', false),
        'cookie' => 'st_consent',
    ],

    'click_id_cookie' => 'st_click_ids',

    'click_id_cookie_minutes' => 60 * 24 * 90,

    'platforms' => [

        'reddit' => [
            'driver' => RedditTracker::class,
            'enabled' => env('REDDIT_ADS_ENABLED', false),
            'client_side' => env('REDDIT_CLIENT_SIDE', true),
            'server_side' => env('REDDIT_SERVER_SIDE', true),
            'pixel_id' => env('REDDIT_PIXEL_ID'),
            'capi_token' => env('REDDIT_CAPI_TOKEN'),
            // Test ID from Events Manager > Event Testing; events with it are not attributed.
            'test_id' => env('REDDIT_TEST_ID'),
            'endpoint' => env('REDDIT_CAPI_ENDPOINT', 'https://ads-api.reddit.com/api/v3/pixels/{pixel_id}/conversion_events'),
            'click_id_param' => 'rdt_cid',
            'cookies' => ['uuid' => '_rdt_uuid'],
            'view' => 'analytics.pixels.reddit',
        ],

        // 'meta' => [
        //     'driver' => \App\Analytics\Providers\Meta\MetaTracker::class,
        //     'enabled' => env('META_ADS_ENABLED', false),
        //     'client_side' => env('META_CLIENT_SIDE', true),
        //     'server_side' => env('META_SERVER_SIDE', true),
        //     'pixel_id' => env('META_PIXEL_ID'),
        //     'capi_token' => env('META_CAPI_TOKEN'),
        //     'test_event_code' => env('META_TEST_EVENT_CODE'),
        //     'click_id_param' => 'fbclid',
        //     'cookies' => ['fbp' => '_fbp', 'fbc' => '_fbc'],
        //     'view' => 'analytics.pixels.meta',
        // ],

        // 'google_ads' => [
        //     'driver' => \App\Analytics\Providers\Google\GoogleAdsTracker::class,
        //     'enabled' => env('GOOGLE_ADS_TRACKING_ENABLED', false),
        //     'client_side' => true,
        //     'server_side' => env('GOOGLE_SERVER_SIDE', false),
        //     'conversion_id' => env('GOOGLE_ADS_ID'),
        //     'purchase_label' => env('GOOGLE_ADS_PURCHASE_LABEL'),
        //     'measurement_id' => env('GA4_MEASUREMENT_ID'),
        //     'api_secret' => env('GA4_API_SECRET'),
        //     'click_id_param' => 'gclid',
        //     'cookies' => [],
        //     'view' => 'analytics.pixels.google-ads',
        // ],

        // 'tiktok' => [
        //     'driver' => \App\Analytics\Providers\TikTok\TikTokTracker::class,
        //     'enabled' => env('TIKTOK_ADS_ENABLED', false),
        //     'client_side' => env('TIKTOK_CLIENT_SIDE', true),
        //     'server_side' => env('TIKTOK_SERVER_SIDE', true),
        //     'pixel_id' => env('TIKTOK_PIXEL_ID'),
        //     'capi_token' => env('TIKTOK_CAPI_TOKEN'),
        //     'click_id_param' => 'ttclid',
        //     'cookies' => ['ttp' => '_ttp'],
        //     'view' => 'analytics.pixels.tiktok',
        // ],

    ],

];
