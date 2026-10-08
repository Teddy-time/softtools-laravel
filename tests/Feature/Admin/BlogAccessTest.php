<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use SoftTools\Affiliates\Models\Affiliate;
use SoftTools\Blog\Filament\BlogPlugin;
use SoftTools\Blog\Filament\Resources\Categories\CategoryResource;
use Tests\TestCase;

class BlogAccessTest extends TestCase
{
    use RefreshDatabase;

    private const BLOG_PAGES = ['/admin/blog/posts', '/admin/blog/posts/create', '/admin/blog/categories', '/admin/blog/tags', '/admin/blog/authors'];

    public function test_admin_can_manage_the_blog(): void
    {
        $this->actingAs(User::factory()->admin()->withMfa()->create());

        foreach (self::BLOG_PAGES as $page) {
            $this->get($page)->assertOk();
        }
    }

    public function test_guest_is_sent_to_login(): void
    {
        foreach (self::BLOG_PAGES as $page) {
            $this->get($page)->assertRedirect('/admin/login');
        }
    }

    public function test_non_admin_user_is_refused(): void
    {
        $this->actingAs(User::factory()->create());

        foreach (self::BLOG_PAGES as $page) {
            $this->get($page)->assertForbidden();
        }
    }

    public function test_signed_in_affiliate_cannot_reach_the_blog(): void
    {
        $this->actingAs(Affiliate::factory()->create(), 'affiliate');

        foreach (self::BLOG_PAGES as $page) {
            $this->get($page)->assertRedirect('/admin/login');
        }
    }

    public function test_blog_is_only_registered_in_the_admin_panel(): void
    {
        $this->assertTrue(Filament::getPanel('admin')->hasPlugin(BlogPlugin::ID));
        $this->assertContains(CategoryResource::class, Filament::getPanel('admin')->getResources());

        $affiliatePanel = Filament::getPanel((string) config('affiliates.panel.id', 'affiliates'));

        $this->assertFalse($affiliatePanel->hasPlugin(BlogPlugin::ID));
        $this->assertEmpty(array_filter(
            $affiliatePanel->getResources(),
            fn (string $resource) => str_starts_with($resource, 'SoftTools\\Blog\\'),
        ));
    }
}
