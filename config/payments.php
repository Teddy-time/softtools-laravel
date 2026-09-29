<?php

$providers = array_values(array_filter(array_map(
    static fn (string $name): string => strtolower(trim($name)),
    explode(',', (string) env('PAYMENT_PROVIDERS', 'polar'))
)));

$default = strtolower(trim((string) env('PAYMENT_DEFAULT', 'polar')));

return [

    /*
    |--------------------------------------------------------------------------
    | Adding a new payment provider
    |--------------------------------------------------------------------------
    |
    | Keep vendor Laravel packages (Cashier, etc.) inside the adapter — do not
    | import them from LicenseService, pricing controllers, or shared views.
    |
    | 1. Composer: install the vendor package if there is one.
    | 2. Config: add a section below (e.g. 'stripe' => [...]) and document env keys
    |    in .env.example.
    | 3. Adapter: implement App\Payments\Contracts\PaymentProvider under
    |    App\Payments\Providers\{Name}\ (checkout, price→plan, sandbox gate).
    |    Put customer provisioning and webhook payload→DTO mapping in that same
    |    folder. Map webhooks to App\Payments\DTOs\PaymentFulfilled / PaymentRevoked
    |    only — LicenseService stays provider-agnostic.
    | 4. Register: $manager->register(...) in AppServiceProvider (and ignore the
    |    package's built-in routes if needed, same pattern as Cashier).
    | 5. Routes: register POST {name}/webhook when the provider is in
    |    PAYMENT_PROVIDERS (see routes/web.php). CSRF except uses PAYMENT_PROVIDERS
    |    in bootstrap/app.php automatically.
    | 6. UI: add a branch in resources/views/payments/checkout-button.blade.php
    |    for the provider's button/JS; load vendor JS only when that provider is
    |    enabled (see layouts/base.blade.php).
    | 7. Enable: append the name to PAYMENT_PROVIDERS; set PAYMENT_DEFAULT if it
    |    should drive pricing CTAs. Prefer composition over a second Billable trait
    |    on User if the vendor package would clash with Paddle's.
    |
    */

    /*
    |--------------------------------------------------------------------------
    | Enabled payment providers
    |--------------------------------------------------------------------------
    |
    | Comma-separated list in PAYMENT_PROVIDERS. Webhooks/routes boot only for
    | names listed here. Pricing CTAs use PAYMENT_DEFAULT (must be enabled).
    |
    */

    'providers' => $providers ?: ['polar'],

    'default' => $default !== '' ? $default : 'polar',

    /*
    |--------------------------------------------------------------------------
    | Plan list prices
    |--------------------------------------------------------------------------
    |
    | Used as the conversion value reported to Google Ads on checkout success.
    | Keep in sync with config/seo.php offers and sections/pricing-plans.blade.php.
    |
    */

    'plan_prices' => [
        'monthly' => 6.99,
        'yearly' => 49,
        'lifetime' => 79,
    ],

    /*
    |--------------------------------------------------------------------------
    | Paddle Billing
    |--------------------------------------------------------------------------
    |
    | Price IDs from the Paddle catalog. Cashier still reads PADDLE_CLIENT_SIDE_TOKEN,
    | PADDLE_API_KEY, PADDLE_WEBHOOK_SECRET, and PADDLE_SANDBOX from the environment.
    | Kept available — set PAYMENT_PROVIDERS=paddle and PAYMENT_DEFAULT=paddle to re-enable.
    |
    */

    'paddle' => [
        'price_monthly' => env('PADDLE_PRICE_PRO_MONTHLY'),
        'price_yearly' => env('PADDLE_PRICE_PRO_YEARLY'),
        'price_lifetime' => env('PADDLE_PRICE_PRO_LIFETIME'),
        'price_test' => env('PADDLE_PRICE_PRO_TEST'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Polar.sh
    |--------------------------------------------------------------------------
    |
    | Product IDs from the Polar catalog. Use sandbox.polar.sh + POLAR_SERVER=sandbox
    | for testing; switch to production credentials when going live.
    | API calls use Laravel HTTP (official Polar REST API) — not the abandoned
    | Speakeasy polar-sh/sdk Composer package. Webhooks use standard-webhooks.
    |
    */

    'polar' => [
        'access_token' => env('POLAR_ACCESS_TOKEN'),
        'webhook_secret' => env('POLAR_WEBHOOK_SECRET'),
        'server' => strtolower(trim((string) env('POLAR_SERVER', 'sandbox'))) ?: 'sandbox',
        'product_monthly' => env('POLAR_PRODUCT_PRO_MONTHLY'),
        'product_yearly' => env('POLAR_PRODUCT_PRO_YEARLY'),
        'product_lifetime' => env('POLAR_PRODUCT_PRO_LIFETIME'),
        'product_test' => env('POLAR_PRODUCT_PRO_TEST'),
    ],

];
