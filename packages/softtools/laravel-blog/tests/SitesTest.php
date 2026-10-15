<?php

namespace SoftTools\Blog\Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use SoftTools\Blog\Models\Category;
use SoftTools\Blog\Models\Post;

/**
 * One app serving several sites sets config('blog.site_id') per request.
 */
class SitesTest extends TestCase
{
    use RefreshDatabase;

    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('blog.enabled', true);
    }

    public function test_a_single_site_stores_no_site(): void
    {
        $post = Post::factory()->create();

        $this->assertSame('', $post->fresh()->site_id);
    }

    public function test_each_site_sees_only_its_own_posts(): void
    {
        $this->asSite('a');
        Post::factory()->create(['title' => 'Post on A', 'slug' => 'hello']);

        $this->asSite('b');
        Post::factory()->create(['title' => 'Post on B', 'slug' => 'hello']);

        $this->assertSame(['Post on B'], Post::query()->pluck('title')->all());
        $this->get('/blog/hello')->assertOk()->assertSee('Post on B')->assertDontSee('Post on A');

        $this->asSite('a');
        $this->get('/blog')->assertOk()->assertSee('Post on A')->assertDontSee('Post on B');
        $this->get('/blog/hello')->assertOk()->assertSee('Post on A');
    }

    public function test_slugs_are_unique_within_a_site_only(): void
    {
        $this->asSite('a');
        $first = Category::query()->create(['name' => 'News']);
        $second = Category::query()->create(['name' => 'News']);

        $this->asSite('b');
        $other = Category::query()->create(['name' => 'News']);

        $this->assertSame(['news', 'news-2', 'news'], [$first->slug, $second->slug, $other->slug]);
    }

    private function asSite(string $id): void
    {
        config(['blog.site_id' => $id]);
    }
}
