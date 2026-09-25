<?php

namespace App\Providers;

use App\Payments\PaymentProviderManager;
use App\Payments\Providers\Paddle\PaddlePaymentProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Laravel\Paddle\Cashier;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(PaymentProviderManager::class, function () {
            $manager = new PaymentProviderManager;
            $manager->register($this->app->make(PaddlePaymentProvider::class));

            return $manager;
        });

        // Always ignore Cashier's built-in routes; we register the webhook only when paddle is enabled.
        Cashier::ignoreRoutes();
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
