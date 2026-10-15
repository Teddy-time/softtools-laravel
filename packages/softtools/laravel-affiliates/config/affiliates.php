<?php

return [

    /*
    |--------------------------------------------------------------------------
    | On/off switch
    |--------------------------------------------------------------------------
    |
    | Off by default, so a site built from a starter only runs an affiliate
    | program when it asks for one. While off, ?ref= links are not tracked,
    | no commissions are recorded, and there is no affiliate panel, admin
    | screen, scheduled job or email. The tables and their data are kept.
    |
    */

    'enabled' => (bool) env('AFFILIATES_ENABLED', false),

    /*
    |--------------------------------------------------------------------------
    | Several sites in one app
    |--------------------------------------------------------------------------
    |
    | When one app serves several sites from one database, set this per
    | request to the current site's id. Affiliates, their deals and payouts
    | are shared by every site (one program); each click, referral and
    | commission records the site it came from. "enabled" is checked per
    | request, so a site can opt out of the program. Leave null for a single
    | site.
    |
    */

    'site_id' => null,

    /*
    |--------------------------------------------------------------------------
    | Link tracking
    |--------------------------------------------------------------------------
    |
    | Affiliate links look like https://example.com/?ref=CODE. The code is kept
    | in a first-party cookie (last click wins) so it is still available when
    | the visitor starts checkout days later.
    |
    */

    'query_parameter' => env('AFFILIATES_QUERY_PARAMETER', 'ref'),

    'cookie' => [
        'name' => env('AFFILIATES_COOKIE', 'affiliate_ref'),
        'days' => (int) env('AFFILIATES_COOKIE_DAYS', 60),
    ],

    // Append the tracking middleware to the "web" group automatically.
    // Disable to register SoftTools\Affiliates\Http\Middleware\TrackAffiliateReferral yourself.
    'register_middleware' => true,

    /*
    |--------------------------------------------------------------------------
    | Commissions
    |--------------------------------------------------------------------------
    |
    | Rates are basis points (2500 = 25%). Amounts are integer minor units
    | (cents). New affiliates start on these defaults; each affiliate's deal
    | can be changed from the admin panel.
    |
    | Models:
    |   first_payment       Commission on the customer's first payment only.
    |   recurring_months    Commission on payments within N months of the first.
    |   recurring_lifetime  Commission on every payment while the customer pays.
    |
    */

    'defaults' => [
        'rate_bp' => (int) env('AFFILIATES_DEFAULT_RATE_BP', 2500),
        'model' => env('AFFILIATES_DEFAULT_MODEL', 'recurring_months'),
        'recurring_months' => (int) env('AFFILIATES_DEFAULT_RECURRING_MONTHS', 12),
    ],

    // Days a commission stays pending (refundable) before it becomes owed.
    'hold_days' => (int) env('AFFILIATES_HOLD_DAYS', 30),

    // Run affiliates:approve-commissions daily via the Laravel scheduler
    // (requires the usual `php artisan schedule:run` cron on the server).
    'schedule' => true,

    // Smallest owed balance (minor units) that is paid out.
    'minimum_payout' => (int) env('AFFILIATES_MINIMUM_PAYOUT', 2500),

    'currency' => env('AFFILIATES_CURRENCY', 'USD'),

    /*
    |--------------------------------------------------------------------------
    | Affiliate panel
    |--------------------------------------------------------------------------
    |
    | A Filament panel where affiliates apply, log in and see their earnings.
    | It uses its own auth guard, user provider and password broker (all
    | registered automatically unless already defined in config/auth.php),
    | so affiliates never share a login with the app's users.
    |
    */

    'panel' => [
        'enabled' => (bool) env('AFFILIATES_PANEL_ENABLED', true),
        'id' => 'affiliates',
        'path' => env('AFFILIATES_PANEL_PATH', 'affiliates'),
        'guard' => 'affiliate',
        'password_broker' => 'affiliates',
        'brand_name' => env('AFFILIATES_PANEL_BRAND'),
        // Allow anyone to apply through the registration form.
        'registration' => (bool) env('AFFILIATES_REGISTRATION', true),
    ],

    // Route name (optionally with #fragment) or URL of the affiliate terms page.
    // When it resolves, applicants must accept the terms before they can apply.
    'terms' => env('AFFILIATES_TERMS', 'affiliate-program#terms'),

    /*
    |--------------------------------------------------------------------------
    | Emails
    |--------------------------------------------------------------------------
    |
    | Affiliates are emailed when their application is received (after they
    | verify their email), when they are approved and when a payout is sent.
    | New applications are also sent to admin_email when it is set.
    |
    */

    'notifications' => [
        'enabled' => (bool) env('AFFILIATES_NOTIFICATIONS', true),
        'admin_email' => env('AFFILIATES_ADMIN_EMAIL'),
    ],

];
