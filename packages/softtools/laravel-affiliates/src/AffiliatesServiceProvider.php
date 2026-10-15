<?php

namespace SoftTools\Affiliates;

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Contracts\Http\Kernel as HttpKernel;
use Illuminate\Foundation\Http\Kernel;
use Illuminate\Support\Facades\Event;
use SoftTools\Affiliates\Commands\ApproveCommissionsCommand;
use SoftTools\Affiliates\Commands\CreateAffiliateCommand;
use SoftTools\Affiliates\Filament\AffiliatePanelProvider;
use SoftTools\Affiliates\Http\Middleware\TrackAffiliateReferral;
use SoftTools\Affiliates\Listeners\SendAffiliateNotifications;
use SoftTools\Affiliates\Models\Affiliate;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class AffiliatesServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('affiliates')
            ->hasConfigFile()
            ->discoversMigrations()
            ->runsMigrations()
            ->hasCommands([
                ApproveCommissionsCommand::class,
                CreateAffiliateCommand::class,
            ]);
    }

    public function packageRegistered(): void
    {
        $this->app->singleton(Affiliates::class);
        $this->app->singleton(CommissionEngine::class);
        $this->app->singleton(Payouts::class);

        $this->registerAuth();

        // Registered even while the program is off: config('affiliates.enabled')
        // is checked per request, so it can differ per site.
        if (config('affiliates.panel.enabled', true)) {
            $this->app->register(AffiliatePanelProvider::class);
        }
    }

    protected function registerAuth(): void
    {
        $guard = (string) config('affiliates.panel.guard', 'affiliate');
        $broker = (string) config('affiliates.panel.password_broker', 'affiliates');

        $defaults = [
            "auth.guards.{$guard}" => ['driver' => 'session', 'provider' => 'affiliates'],
            'auth.providers.affiliates' => ['driver' => 'eloquent', 'model' => Affiliate::class],
            "auth.passwords.{$broker}" => [
                'provider' => 'affiliates',
                'table' => 'affiliate_password_reset_tokens',
                'expire' => 60,
                'throttle' => 60,
            ],
        ];

        foreach ($defaults as $key => $value) {
            if (! config()->has($key)) {
                config([$key => $value]);
            }
        }
    }

    public function packageBooted(): void
    {
        Event::subscribe(SendAffiliateNotifications::class);

        // A completed password reset proves the affiliate owns the inbox, so
        // admin-created affiliates are not asked to verify their email again.
        Event::listen(function (PasswordReset $event) {
            if ($event->user instanceof Affiliate && ! $event->user->hasVerifiedEmail()) {
                $event->user->markEmailAsVerified();
            }
        });

        // The console has no site, so the .env switch decides. In an app serving
        // several sites, switch the program on in .env and off per site.
        if (config('affiliates.enabled') && config('affiliates.schedule', true)) {
            $this->callAfterResolving(Schedule::class, function (Schedule $schedule) {
                $schedule->command('affiliates:approve-commissions')->dailyAt('03:15')->withoutOverlapping();
            });
        }

        if (config('affiliates.register_middleware', true)) {
            $this->callAfterResolving(HttpKernel::class, function ($kernel) {
                if ($kernel instanceof Kernel) {
                    $kernel->appendMiddlewareToGroup('web', TrackAffiliateReferral::class);
                }
            });
        }
    }
}
