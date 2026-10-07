<?php

namespace SoftTools\Affiliates\Tests;

use BladeUI\Heroicons\BladeHeroiconsServiceProvider;
use BladeUI\Icons\BladeIconsServiceProvider;
use Filament\Actions\ActionsServiceProvider;
use Filament\FilamentServiceProvider;
use Filament\Forms\FormsServiceProvider;
use Filament\Infolists\InfolistsServiceProvider;
use Filament\Notifications\NotificationsServiceProvider;
use Filament\QueryBuilder\QueryBuilderServiceProvider;
use Filament\Schemas\SchemasServiceProvider;
use Filament\Support\SupportServiceProvider;
use Filament\Tables\TablesServiceProvider;
use Filament\Widgets\WidgetsServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Support\Facades\Route;
use Kirschbaum\PowerJoins\PowerJoinsServiceProvider;
use Livewire\LivewireServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;
use RyanChandler\BladeCaptureDirective\BladeCaptureDirectiveServiceProvider;
use SoftTools\Affiliates\AffiliatesServiceProvider;
use SoftTools\Affiliates\Tests\Fixtures\AdminPanelProvider;
use SoftTools\Affiliates\Tests\Fixtures\User;
use Spatie\Activitylog\ActivitylogServiceProvider;

/**
 * Boots the package in a bare Laravel app (Orchestra Testbench) with Filament,
 * a minimal admin panel using the AffiliatesPlugin, and a few public routes.
 */
abstract class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        // When run from a host app's suite, RefreshDatabase may already be marked as
        // migrated for the host's connection; this app's in-memory database is separate.
        if (! isset(RefreshDatabaseState::$inMemoryConnections['testing'])) {
            RefreshDatabaseState::$migrated = false;
        }

        parent::setUp();
    }

    protected function getPackageProviders($app): array
    {
        return [
            BladeCaptureDirectiveServiceProvider::class,
            BladeHeroiconsServiceProvider::class,
            BladeIconsServiceProvider::class,
            PowerJoinsServiceProvider::class,
            LivewireServiceProvider::class,
            SupportServiceProvider::class,
            ActionsServiceProvider::class,
            FormsServiceProvider::class,
            InfolistsServiceProvider::class,
            NotificationsServiceProvider::class,
            QueryBuilderServiceProvider::class,
            SchemasServiceProvider::class,
            TablesServiceProvider::class,
            WidgetsServiceProvider::class,
            FilamentServiceProvider::class,
            ActivitylogServiceProvider::class,
            AffiliatesServiceProvider::class,
            AdminPanelProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('app.key', 'base64:'.base64_encode(str_repeat('a', 32)));
        $app['config']->set('database.default', 'testing');
        $app['config']->set('auth.providers.users.model', User::class);
        $app['config']->set('mail.default', 'array');
    }

    protected function defineDatabaseMigrations(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/database/migrations');
    }

    protected function defineRoutes($router): void
    {
        Route::middleware('web')->group(function () {
            foreach (['/', '/features', '/pricing'] as $path) {
                Route::get($path, fn () => 'ok');
            }

            Route::get('/affiliate-program', fn () => 'terms')->name('affiliate-program');
        });
    }
}
