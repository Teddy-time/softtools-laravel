<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Multi-site mode
    |--------------------------------------------------------------------------
    |
    | Off: one site. Every request is served as the default site, whatever
    | its domain, with the settings in .env (the app as it always was).
    |
    | On: several brands from this one install and database. Each request is
    | matched to a site by its domain (php artisan site:create / site:domain);
    | unknown domains get a 404. A site's own settings (php artisan
    | site:config) override .env for its requests.
    |
    */

    'enabled' => (bool) env('TENANCY_ENABLED', false),

    /*
    |--------------------------------------------------------------------------
    | Default site
    |--------------------------------------------------------------------------
    |
    | Id of the site used in single-site mode, by console commands, and for
    | rows that existed before multi-site support. Created automatically.
    |
    */

    'default' => env('TENANCY_DEFAULT_SITE', 'default'),

];
