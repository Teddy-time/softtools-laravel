<?php

namespace App\Providers;

use App\Analytics\AnalyticsManager;
use App\Analytics\Listeners\TrackPurchaseConversion;
use App\Payments\Events\PurchaseCompleted;
use App\Payments\PaymentProviderManager;
use App\Payments\Providers\Paddle\PaddlePaymentProvider;
use App\Payments\Providers\Polar\PolarPaymentProvider;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Event;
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
            $manager->register($this->app->make(PolarPaymentProvider::class));

            return $manager;
        });

        $this->app->singleton(AnalyticsManager::class);

        // Always ignore Cashier's built-in routes; we register the webhook only when paddle is enabled.
        Cashier::ignoreRoutes();
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if ($this->app->environment('production') || str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        $this->bootAnalytics();
    }

    protected function bootAnalytics(): void
    {
        Event::listen(PurchaseCompleted::class, TrackPurchaseConversion::class);

        // Pixel and consent cookies are written by browser JS, unencrypted.
        EncryptCookies::except(array_filter([
            ...$this->app->make(AnalyticsManager::class)->allCookieNames(),
            config('analytics.consent.cookie'),
        ]));

        Blade::directive('track', fn (string $expression) => "<?php echo \App\Analytics\Support\ClientEvent::script({$expression}); ?>");
    }
}
