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
        // Registered even while the blog is off: config('blog.enabled') is
        // checked per request (EnsureBlogIsEnabled), so it can differ per site.
        if (config('blog.routes.enabled', true)) {
            $this->loadRoutesFrom(__DIR__.'/../routes/web.php');
        }
    }
}
