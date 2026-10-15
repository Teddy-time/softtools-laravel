<?php

namespace SoftTools\Blog\Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use SoftTools\Blog\Filament\Resources\Posts\PostResource;
use SoftTools\Blog\Models\Post;
use SoftTools\Blog\Tests\Fixtures\User;

/**
 * Boots the test app with BLOG_ENABLED=false, as a site that doesn't use the blog would.
 */
class SwitchedOffTest extends TestCase
{
    use RefreshDatabase;

    /** @var array{0: string|false, 1: mixed, 2: mixed} */
    private array $previousEnv;

    protected function setUp(): void
    {
        $this->previousEnv = $this->setEnv('false');

        parent::setUp();
    }

    protected function tearDown(): void
    {
        parent::tearDown();

        $this->restoreEnv($this->previousEnv);
    }

    public function test_blog_is_off_unless_switched_on(): void
    {
        $previous = $this->setEnv(null);
        $config = require __DIR__.'/../config/blog.php';
        $this->restoreEnv($previous);

        $this->assertFalse($config['enabled']);
    }

    public function test_switched_off_blog_has_no_public_pages(): void
    {
        Post::factory()->create(['slug' => 'hello']);

        $this->get('/blog')->assertNotFound();
        $this->get('/blog/hello')->assertNotFound();
        $this->get('/blog/feed.xml')->assertNotFound();
    }

    public function test_switched_off_blog_has_no_admin_screens(): void
    {
        $this->actingAs(User::admin());

        $this->assertFalse(PostResource::canAccess());
        $this->get('/admin/blog/posts')->assertNotFound();
        $this->get('/admin')->assertOk()->assertDontSee('/admin/blog/posts', false);
    }

    public function test_the_blog_can_be_switched_on_per_request(): void
    {
        // An app serving several sites sets this per request for the current site.
        config(['blog.enabled' => true]);
        Post::factory()->create(['slug' => 'hello']);

        $this->get('/blog')->assertOk();
        $this->get('/blog/hello')->assertOk();
    }

    /**
     * @return array{0: string|false, 1: mixed, 2: mixed}
     */
    private function setEnv(?string $value): array
    {
        $previous = [getenv('BLOG_ENABLED'), $_ENV['BLOG_ENABLED'] ?? null, $_SERVER['BLOG_ENABLED'] ?? null];

        if ($value === null) {
            putenv('BLOG_ENABLED');
            unset($_ENV['BLOG_ENABLED'], $_SERVER['BLOG_ENABLED']);
        } else {
            putenv("BLOG_ENABLED={$value}");
            $_ENV['BLOG_ENABLED'] = $_SERVER['BLOG_ENABLED'] = $value;
        }

        return $previous;
    }

    /**
     * @param  array{0: string|false, 1: mixed, 2: mixed}  $previous
     */
    private function restoreEnv(array $previous): void
    {
        [$env, $envConst, $server] = $previous;

        $env === false ? putenv('BLOG_ENABLED') : putenv("BLOG_ENABLED={$env}");

        if ($envConst === null) {
            unset($_ENV['BLOG_ENABLED']);
        } else {
            $_ENV['BLOG_ENABLED'] = $envConst;
        }

        if ($server === null) {
            unset($_SERVER['BLOG_ENABLED']);
        } else {
            $_SERVER['BLOG_ENABLED'] = $server;
        }
    }
}
