<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use SoftTools\Affiliates\Models\Affiliate;
use Tests\TestCase;

/**
 * Boots the site with BLOG_ENABLED=false and AFFILIATES_ENABLED=false, as a new
 * site built from the starter would be until it switches them on.
 */
class FeatureSwitchesTest extends TestCase
{
    use RefreshDatabase;

    private const SWITCHES = ['BLOG_ENABLED', 'AFFILIATES_ENABLED'];

    /** @var array<string, array{0: string|false, 1: mixed, 2: mixed}> */
    private array $previousEnv = [];

    protected function setUp(): void
    {
        foreach (self::SWITCHES as $name) {
            $this->previousEnv[$name] = [getenv($name), $_ENV[$name] ?? null, $_SERVER[$name] ?? null];
            putenv("{$name}=false");
            $_ENV[$name] = $_SERVER[$name] = 'false';
        }

        parent::setUp();
    }

    protected function tearDown(): void
    {
        parent::tearDown();

        foreach ($this->previousEnv as $name => [$env, $envConst, $server]) {
            $env === false ? putenv($name) : putenv("{$name}={$env}");

            if ($envConst === null) {
                unset($_ENV[$name]);
            } else {
                $_ENV[$name] = $envConst;
            }

            if ($server === null) {
                unset($_SERVER[$name]);
            } else {
                $_SERVER[$name] = $server;
            }
        }
    }

    public function test_switched_off_features_have_no_pages(): void
    {
        $this->get('/blog')->assertNotFound();
        $this->get('/blog/feed.xml')->assertNotFound();
        $this->get('/affiliate-program')->assertNotFound();
        $this->get('/affiliates/login')->assertNotFound();

        $this->actingAs(User::factory()->admin()->withMfa()->create());

        foreach (['/admin/blog/posts', '/admin/affiliates', '/admin/payouts'] as $page) {
            $this->get($page)->assertNotFound();
        }
    }

    public function test_site_pages_leave_switched_off_features_out(): void
    {
        $this->get('/faq')
            ->assertOk()
            ->assertDontSee('>Blog</a>', false)
            ->assertDontSee('>Affiliates</a>', false);

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertDontSee('/blog')
            ->assertDontSee('/affiliate-program');

        $this->get('/privacy-policy')
            ->assertOk()
            ->assertDontSee('Affiliate Referral Links')
            ->assertDontSee('Affiliate Accounts');
    }

    public function test_referral_links_are_not_tracked(): void
    {
        Affiliate::factory()->create(['code' => 'john']);

        $this->get('/?ref=john')->assertOk()->assertCookieMissing((string) config('affiliates.cookie.name'));
    }
}
