# SoftTools — Laravel SaaS Platform (Portfolio Showcase)

> **Archived Portfolio Snapshot:** This repository is a read-only, forkable snapshot of the SoftTools Laravel application published for portfolio and educational reference. Production deployments for [www.softtools.dev](https://www.softtools.dev) run from a separate private monorepo.

SoftTools is a **Laravel 13 + Filament 5** backend and marketing platform built to power a browser-extension SaaS (**AI Folders** for Claude, ChatGPT, and Gemini). It handles subscription and lifetime billing, webhook-driven license key provisioning, activation limits, multi-brand tenancy, server-side conversion tracking, a Filament admin panel with MFA, and two reusable local Composer packages for blogging and affiliate marketing.

![SoftTools AI Folders Sidebar Panel](public/images/product/sidebar-panel.png)

---

## Key Features

- **Dual Payment Providers (Polar.sh & Paddle Billing)**
  - Pluggable payment architecture under `app/Payments/` with `PAYMENT_PROVIDERS` and `PAYMENT_DEFAULT` switches.
  - Signed webhook verification (`standard-webhooks/standard-webhooks` for Polar, `laravel/cashier-paddle` for Paddle) with idempotent order/subscription handling.
- **License Key Provisioning & Activation API**
  - Automatic license generation (`app/Services/LicenseService.php`) on checkout completion, email delivery (`app/Mail/LicenseKeyMail.php`), and per-license device activation limits (`LICENSE_MAX_ACTIVATIONS`).
  - Public JSON API (`routes/api.php`) for browser-extension license activation, validation, and deactivation.
- **Multi-Brand Tenancy**
  - Host-based multi-site support (`app/Tenancy/`, `config/sites.php`, `stancl/tenancy`) so a single Laravel installation can serve multiple brands on separate domains with per-site configuration and canonical host redirects.
- **Filament 5 Admin Panel + MFA**
  - Configurable admin path (`ADMIN_PATH`) and enforced MFA (`ADMIN_MFA_REQUIRED=true`), activity logging via `spatie/laravel-activitylog`, and an `admin:create` Artisan command.
- **Modular Local Composer Packages (`packages/softtools/`)**
  - `softtools/laravel-blog`: Full blog engine with public routes (`/blog`), draft signed preview links, taxonomies, and Filament admin resources (feature-flagged via `BLOG_ENABLED`).
  - `softtools/laravel-affiliates`: Referral tracking (`?ref=`), HMAC visitor hashing, commission calculation, affiliate portal (`/affiliates`), and Filament admin resources (feature-flagged via `AFFILIATES_ENABLED`).
- **SEO & Server-Side Conversion Analytics**
  - Dynamic XML sitemap, canonical URLs, JSON-LD SoftwareApplication schema, and Open Graph metadata (`app/Support/Seo.php`).
  - Server-side and client-side conversion tracking (`app/Analytics/`, `config/analytics.php`) for Google Ads and Reddit Conversions API (CAPI).

---

## Architecture Overview

```mermaid
flowchart LR
    Browser["Browser / Extension"] --> Web["Laravel Web & API Routes"]
    Web --> Tenancy["Multi-Site Tenancy (config/sites.php)"]
    Tenancy --> Checkout["Payments Layer (Polar / Paddle)"]
    Checkout --> Webhook["Signed Webhook Handler"]
    Webhook --> License["LicenseService (Generate + Email Key)"]
    Webhook --> Analytics["Conversion Tracking (Google Ads / Reddit CAPI)"]
    Webhook --> Affiliates["laravel-affiliates (Commission Attribution)"]
    Admin["Filament 5 Admin (/admin + MFA)"] --> Tenancy
```

### Repository Layout

| Path | Description |
| --- | --- |
| `app/Payments/` | Polar.sh & Paddle payment provider abstractions and webhook handlers |
| `app/Services/LicenseService.php` | License key generation, activation, validation, and seat limits |
| `app/Tenancy/` & `config/sites.php` | Multi-brand host resolution and per-site overrides |
| `app/Filament/` | Filament 5 admin panel resources, widgets, and MFA configuration |
| `app/Analytics/` | Google Ads & Reddit CAPI conversion tracking |
| `packages/softtools/laravel-blog/` | Reusable Laravel + Filament blog package |
| `packages/softtools/laravel-affiliates/` | Reusable Laravel + Filament affiliate program package |
| `tests/` | Feature and unit tests covering payments, licensing, admin, and packages |

---

## Local Setup

### Requirements

- PHP **8.4+** (with `mbstring`, `xml`, `ctype`, `json`, `bcmath`, `fileinfo`, `tokenizer`, `openssl`, `pdo`, `intl`)
- Composer 2
- Node.js **20+** & npm
- MariaDB / MySQL (or SQLite for quick local testing)

### Quick Start

```bash
# 1. Clone or fork the repository
git clone https://github.com/Teddy-time/softtools-laravel.git
cd softtools-laravel

# 2. Install PHP & JS dependencies
composer install
npm install

# 3. Configure environment
cp .env.example .env
php artisan key:generate

# 4. Update DB_* values in .env, then run migrations
php artisan migrate

# 5. Create an admin user for Filament (/admin)
php artisan admin:create admin@example.com --password="choose-a-strong-password"

# 6. Build front-end assets & start the dev server
npm run build
php artisan serve
```

For Polar.sh sandbox testing, create a sandbox account at [sandbox.polar.sh](https://sandbox.polar.sh), generate an access token and webhook secret, and populate `POLAR_*` in your local `.env`.

---

## Environment Variable Reference

| Group | Key Variables | Notes |
| --- | --- | --- |
| **Core** | `APP_URL`, `APP_ENV`, `APP_DEBUG`, `APP_KEY` | Set `APP_DEBUG=false` in production |
| **Tenancy** | `TENANCY_ENABLED`, `TENANCY_DEFAULT_SITE` | Enable to serve multiple brands via `config/sites.php` |
| **Payments** | `PAYMENT_PROVIDERS`, `PAYMENT_DEFAULT` | Supports `polar`, `paddle`, or both |
| **Polar.sh** | `POLAR_ACCESS_TOKEN`, `POLAR_WEBHOOK_SECRET`, `POLAR_SERVER`, `POLAR_PRODUCT_*` | Use `POLAR_SERVER=sandbox` locally |
| **Paddle** | `PADDLE_API_KEY`, `PADDLE_WEBHOOK_SECRET`, `PADDLE_SANDBOX`, `PADDLE_PRICE_*` | Optional alternative payment provider |
| **Licensing** | `LICENSE_MAX_ACTIVATIONS` | Default maximum activations per license key (`4`) |
| **Admin** | `ADMIN_PATH`, `ADMIN_MFA_REQUIRED` | Use a non-default `ADMIN_PATH` and keep MFA enabled in production |
| **Feature Flags** | `BLOG_ENABLED`, `AFFILIATES_ENABLED` | Toggle the local `laravel-blog` and `laravel-affiliates` packages |
| **Analytics** | `ANALYTICS_ENABLED`, `GOOGLE_ADS_ID`, `REDDIT_ADS_ENABLED`, `REDDIT_CAPI_TOKEN` | Optional client/server conversion tracking |

---

## Running Tests

```bash
php artisan test
```

The test suite covers the core application as well as both local packages (`packages/softtools/laravel-blog/tests` and `packages/softtools/laravel-affiliates/tests`). A GitHub Actions workflow in `.github/workflows/tests.yml` runs the suite on PHP 8.4.

---

## Note on Front-End Styling

The original marketing pages used a commercial Tailwind CSS template that cannot be redistributed in a public repository. For this public snapshot, the commercial template's source stylesheets, demo page, and stock imagery have been stripped and replaced with minimal Tailwind CSS (`resources/scss/style.scss`) and vanilla JavaScript (`resources/js/app.js`). All Laravel backend logic, Filament admin panels, payment integrations, local packages, and tests are preserved intact.

---

## License

This project is open-sourced under the [MIT License](LICENSE).
