<?php

namespace SoftTools\Affiliates;

use Illuminate\Contracts\Http\Kernel as HttpKernel;
use Illuminate\Foundation\Http\Kernel;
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
                CreateAffiliateCommand::class,
            ]);
    }

    public function packageRegistered(): void
    {
        $this->app->singleton(Affiliates::class);
        $this->app->singleton(CommissionEngine::class);
    }

    public function packageBooted(): void
    {
        if (config('affiliates.register_middleware', true)) {
            $this->callAfterResolving(HttpKernel::class, function ($kernel) {
                if ($kernel instanceof Kernel) {
                    $kernel->appendMiddlewareToGroup('web', TrackAffiliateReferral::class);
                }
            });
        }
    }
}
