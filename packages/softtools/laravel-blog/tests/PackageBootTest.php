<?php

namespace SoftTools\Blog\Tests;

use SoftTools\Blog\Blog;
use SoftTools\Blog\BlogServiceProvider;
use SoftTools\Blog\Tests\Fixtures\User;

class PackageBootTest extends TestCase
{
    public function test_provider_is_registered(): void
    {
        $this->assertNotNull($this->app->getProvider(BlogServiceProvider::class));
    }

    public function test_config_is_merged(): void
    {
        $this->assertSame('blog', config('blog.routes.prefix'));
        $this->assertSame('public', config('blog.disk'));
        $this->assertSame(12, config('blog.per_page'));
    }

    public function test_user_model_defaults_to_the_auth_provider_model(): void
    {
        $this->assertSame(User::class, app(Blog::class)->userModel());

        config(['blog.user_model' => 'Custom\\User']);

        $this->assertSame('Custom\\User', app(Blog::class)->userModel());
    }

    public function test_upload_directories_are_relative_to_the_blog_directory(): void
    {
        $this->assertSame('blog', app(Blog::class)->directory());
        $this->assertSame('blog/featured', app(Blog::class)->directory('featured'));
    }
}
