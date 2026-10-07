<?php

namespace SoftTools\Affiliates;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Contracts\Http\Kernel as HttpKernel;
use Illuminate\Foundation\Http\Kernel;
use SoftTools\Affiliates\Commands\ApproveCommissionsCommand;
use SoftTools\Affiliates\Commands\CreateAffiliateCommand;
use SoftTools\Affiliates\Http\Middleware\TrackAffiliateReferral;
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
    }

    public function packageBooted(): void
    {
        if (config('affiliates.schedule', true)) {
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
