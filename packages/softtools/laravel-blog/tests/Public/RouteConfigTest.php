<?php

namespace SoftTools\Blog\Tests\Public;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Orchestra\Testbench\Attributes\DefineEnvironment;
use SoftTools\Blog\Models\Post;
use SoftTools\Blog\Tests\TestCase;

class RouteConfigTest extends TestCase
{
    use RefreshDatabase;

    protected function disableRoutes($app): void
    {
        $app['config']->set('blog.routes.enabled', false);
    }

    protected function useArticlesPrefix($app): void
    {
        $app['config']->set('blog.routes.prefix', 'articles');
    }

    #[DefineEnvironment('disableRoutes')]
    public function test_routes_can_be_disabled_for_headless_use(): void
    {
        $this->get('/blog')->assertNotFound();
        $this->assertFalse(app('router')->has('blog.index'));
    }

    #[DefineEnvironment('useArticlesPrefix')]
    public function test_prefix_is_configurable(): void
    {
        $post = Post::factory()->create(['slug' => 'hello']);

        $this->get('/articles')->assertOk();
        $this->get('/articles/hello')->assertOk();
        $this->assertStringEndsWith('/articles/hello', $post->url());
    }
}
