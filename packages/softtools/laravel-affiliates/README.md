# softtools/laravel-affiliates

Affiliate program for Laravel: referral links, commissions with per-affiliate deals, payouts, an admin plugin for Filament and a self-service affiliate panel.

- Links like `https://example.com/?ref=CODE` set a first-party cookie (60 days, last click wins) and log clicks.
- Each affiliate has their own deal: a rate plus one of three models (first payment only, recurring for N months, recurring for life). The deal is copied onto the customer at their first payment.
- Commissions are held for 30 days (refund window), then become owed. Refunds reverse or reduce them; refunds after payout create negative adjustments.
- Admin plugin: affiliates (applications, approve/reject/suspend, deals), customers, clicks, commissions, payouts, history, "ready to pay" list and CSV exports.
- Affiliate panel at `/affiliates`: apply, verify email, log in, referral link, earnings, commissions, payouts and payout details. Uses its own `affiliate` guard.
- Emails: application received, new application (to admin), approved, payout sent.

Money is stored as integer minor units (cents); rates as basis points (2500 = 25%).

## Requirements

PHP 8.4, Laravel 12 or 13, Filament 5, `spatie/laravel-activitylog` 5 (its `activity_log` migration must be published in the app).

## Installation

Add the repository and require the package (path repository shown; a VCS repository works the same way):

```json
"repositories": [
    { "type": "path", "url": "packages/softtools/*", "options": { "symlink": true } }
],
"require": {
    "softtools/laravel-affiliates": "@dev"
}
```

```bash
composer update softtools/laravel-affiliates
php artisan vendor:publish --tag=activitylog-migrations   # if not done yet
php artisan migrate
```

The package's migrations, config, guard, password broker, tracking middleware (appended to the `web` group), affiliate panel and daily `affiliates:approve-commissions` schedule are registered automatically. Make sure the Laravel scheduler runs on the server.

The affiliate program is off until you turn it on in `.env`:

```dotenv
AFFILIATES_ENABLED=true
```

While it is off, `?ref=` links are not tracked, `checkoutMetadata()` returns `[]`, `recordSale()` and `recordRefund()` record nothing, and the affiliate panel, admin screens, scheduled job and emails are not registered. Migrations still run and existing data is kept. Call `Affiliates::enabled()` to hide your own affiliate links and pages. Run `php artisan config:clear` after changing it if your config is cached.

Add the plugin to your admin panel:

```php
$panel->plugin(\SoftTools\Affiliates\Filament\AffiliatesPlugin::make());
```

## Connecting payments

The package does not talk to payment providers. Your app passes the referral code into checkout and reports sales and refunds.

At checkout, put the visitor's code into the provider's metadata/custom data:

```php
$metadata = Affiliates::checkoutMetadata($request); // ['affiliate' => 'code'] or []
```

When a payment succeeds (first payments and renewals) and when it is refunded:

```php
use SoftTools\Affiliates\Data\Refund;
use SoftTools\Affiliates\Data\Sale;
use SoftTools\Affiliates\Facades\Affiliates;

Affiliates::recordSale(new Sale(
    provider: 'polar',
    orderId: $order->id,
    amount: $netAmountInCents,          // excluding tax
    currency: 'USD',
    customerEmail: $email,              // blocks self-referrals
    paidAt: $paidAt,
    referralCode: Affiliates::codeFromMetadata($metadata),
    subscriptionId: $subscriptionId,    // renewals are credited through this
));

Affiliates::recordRefund(new Refund(
    provider: 'polar',
    orderId: $order->id,
    totalRefunded: $cumulativeRefundedInCents, // null = fully refunded
));
```

Both calls are idempotent per `provider` + `orderId`, so webhook retries are safe. Call them so that a failure can never block order fulfilment (for example in a listener wrapped in try/catch).

## Configuration

Publish with `php artisan vendor:publish --tag=affiliates-config` if you need to change more than the environment variables below.

| Variable | Default | Meaning |
| --- | --- | --- |
| `AFFILIATES_ENABLED` | false | Master switch for the whole affiliate program |
| `AFFILIATES_DEFAULT_RATE_BP` | 2500 | Default rate for new affiliates (basis points) |
| `AFFILIATES_DEFAULT_MODEL` | recurring_months | `first_payment`, `recurring_months` or `recurring_lifetime` |
| `AFFILIATES_DEFAULT_RECURRING_MONTHS` | 12 | Months for `recurring_months` |
| `AFFILIATES_COOKIE_DAYS` | 60 | Referral cookie lifetime |
| `AFFILIATES_HOLD_DAYS` | 30 | Days before a commission becomes owed |
| `AFFILIATES_MINIMUM_PAYOUT` | 2500 | Smallest balance listed as ready to pay (minor units) |
| `AFFILIATES_PANEL_ENABLED` | true | Serve the affiliate panel |
| `AFFILIATES_PANEL_PATH` | affiliates | Affiliate panel URL path |
| `AFFILIATES_REGISTRATION` | true | Allow public applications |
| `AFFILIATES_TERMS` | affiliate-program#terms | Route name or URL of the terms; applicants must accept them when it resolves |
| `AFFILIATES_ADMIN_EMAIL` | (none) | Receives new-application emails |

`affiliates.enabled` is read on every request, so it can differ per request: when it is off the program's pages, panel and admin resources answer 404 and referral links are not tracked. The daily approval schedule follows the value at boot.

## Multiple sites

An app serving several sites (brands, domains) runs one shared program: affiliates log in once and earn on every site. Set `affiliates.site_id` to the current site's id per request and each click, referral and commission records the site it came from (refund adjustments keep the site of the sale).

## Commands

- `affiliates:create {email} --name= --code= --rate= --model= --months=` creates an approved affiliate and emails them a link to set their password.
- `affiliates:approve-commissions` moves commissions past the hold period to owed (scheduled daily).

## Testing

```bash
composer install
composer test
```

Tests run on Orchestra Testbench with a minimal admin panel (`tests/Fixtures`), so they need no host application. Inside a host app they can also run as part of the app's suite.
