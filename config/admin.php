<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Admin panel (/admin)
    |--------------------------------------------------------------------------
    |
    | Access is limited to users with is_admin = true (see `php artisan admin:create`).
    | When mfa_required is on, admins must set up an authenticator app on
    | first login before they can use the panel.
    |
    */

    'path' => env('ADMIN_PATH', 'admin'),

    'mfa_required' => (bool) env('ADMIN_MFA_REQUIRED', true),

];
