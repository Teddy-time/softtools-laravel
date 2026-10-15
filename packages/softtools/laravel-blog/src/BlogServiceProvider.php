<?php

namespace SoftTools\Blog;

use SoftTools\Blog\Commands\InstallCommand;
use SoftTools\Blog\Support\Layout;
use SoftTools\Blog\Support\Markdown;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class BlogServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('blog')
            ->hasConfigFile()
            ->hasViews('blog')
            ->hasTranslations()
            ->hasAssets()
            ->discoversMigrations()
            ->runsMigrations()
            ->hasCommand(InstallCommand::class);
    }

    public function packageRegistered(): void
    {
        $this->app->singleton(Blog::class);
        $this->app->singleton(Markdown::class);
        $this->app->singleton(Layout::class);
    }

    public function packageBooted(): void
    {
        if (config('blog.enabled') && config('blog.routes.enabled', true)) {
            $this->loadRoutesFrom(__DIR__.'/../routes/web.php');
        }
    }
}
