<?php

namespace SoftTools\Blog;

use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class BlogServiceProvider extends PackageServiceProvider
{
    public function configurePackage(Package $package): void
    {
        $package
            ->name('blog')
            ->hasConfigFile();
    }

    public function packageRegistered(): void
    {
        $this->app->singleton(Blog::class);
    }
}
