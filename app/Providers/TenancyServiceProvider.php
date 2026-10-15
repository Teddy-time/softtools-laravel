<?php

namespace App\Providers;

use App\Tenancy\ApplySiteConfig;
use App\Tenancy\Sites;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Stancl\Tenancy\Events\TenancyBootstrapped;
use Stancl\Tenancy\Events\TenancyEnded;
use Stancl\Tenancy\Events\TenancyInitialized;
use Stancl\Tenancy\Listeners\BootstrapTenancy;
use Stancl\Tenancy\Listeners\RevertToCentralContext;

/**
 * Wires stancl/tenancy in single-database mode: a site is "initialized" per
 * request (App\Http\Middleware\IdentifySite) or per queued job, and its
 * settings are applied by ApplySiteConfig.
 */
class TenancyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(Sites::class);
        $this->app->singleton(ApplySiteConfig::class);
    }

    public function boot(): void
    {
        Event::listen(TenancyInitialized::class, BootstrapTenancy::class);
        Event::listen(TenancyEnded::class, RevertToCentralContext::class);

        Event::listen(TenancyBootstrapped::class, function (TenancyBootstrapped $event) {
            $this->app->make(ApplySiteConfig::class)->apply($event->tenancy->tenant);
        });

        Event::listen(TenancyEnded::class, function () {
            $this->app->make(ApplySiteConfig::class)->revert();
        });

        // Outside a request (console, before identification) the packages
        // work on the default site's rows.
        $default = $this->app->make(Sites::class)->defaultId();

        config([
            'blog.site_id' => config('blog.site_id') ?? $default,
            'affiliates.site_id' => config('affiliates.site_id') ?? $default,
        ]);
    }
}
