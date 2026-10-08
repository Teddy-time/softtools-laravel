<?php

namespace SoftTools\Blog\Tests;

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
use Kirschbaum\PowerJoins\PowerJoinsServiceProvider;
use Livewire\LivewireServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;
use RyanChandler\BladeCaptureDirective\BladeCaptureDirectiveServiceProvider;
use SoftTools\Blog\BlogServiceProvider;
use SoftTools\Blog\Tests\Fixtures\AdminPanelProvider;
use SoftTools\Blog\Tests\Fixtures\User;

/**
 * Boots the package in a bare Laravel app (Orchestra Testbench) with Filament
 * and a minimal admin panel, so nothing from a host app is assumed.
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
            BlogServiceProvider::class,
            AdminPanelProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('app.key', 'base64:'.base64_encode(str_repeat('a', 32)));
        $app['config']->set('app.name', 'Test Site');
        $app['config']->set('app.url', 'https://example.test');
        $app['config']->set('database.default', 'testing');
        $app['config']->set('auth.providers.users.model', User::class);
        $app['view']->addLocation(__DIR__.'/Fixtures/views');
    }

    /**
     * Render blog pages inside the fixture host layout instead of the standalone one.
     */
    protected function useHostLayout(): void
    {
        config(['blog.layout' => [
            'view' => 'host-layout',
            'content_section' => 'main',
            'head_stack' => 'host_head',
            'sections' => [
                'title' => 'page_title',
                'description' => 'page_description',
            ],
            'header' => 'host-nav',
        ]]);
    }

    protected function defineDatabaseMigrations(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/database/migrations');
    }
}
