<?php

namespace SoftTools\Blog\Tests\Admin;

use Filament\Actions\DeleteAction;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use SoftTools\Blog\Filament\BlogPlugin;
use SoftTools\Blog\Filament\Resources\Authors\Pages\CreateAuthor;
use SoftTools\Blog\Filament\Resources\Authors\Pages\EditAuthor;
use SoftTools\Blog\Filament\Resources\Categories\Pages\CreateCategory;
use SoftTools\Blog\Filament\Resources\Categories\Pages\EditCategory;
use SoftTools\Blog\Filament\Resources\Categories\Pages\ListCategories;
use SoftTools\Blog\Filament\Resources\Tags\Pages\ManageTags;
use SoftTools\Blog\Models\Author;
use SoftTools\Blog\Models\Category;
use SoftTools\Blog\Models\Tag;
use SoftTools\Blog\Tests\Fixtures\User;
use SoftTools\Blog\Tests\TestCase;

class TaxonomyAdminTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::admin();
        $this->actingAs($this->admin);
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_pages_render_under_the_blog_url_prefix(): void
    {
        $category = Category::factory()->create();
        $author = Author::factory()->create();
        Tag::factory()->create(['name' => 'laravel']);

        $this->get('/admin/blog/categories')->assertOk()->assertSee($category->name);
        $this->get('/admin/blog/categories/create')->assertOk();
        $this->get("/admin/blog/categories/{$category->id}/edit")->assertOk();
        $this->get('/admin/blog/tags')->assertOk()->assertSee('laravel');
        $this->get('/admin/blog/authors')->assertOk()->assertSee($author->name);
        $this->get('/admin/blog/authors/create')->assertOk();
        $this->get("/admin/blog/authors/{$author->id}/edit")->assertOk();
    }

    public function test_resources_are_grouped_under_blog_in_the_menu(): void
    {
        $this->get('/admin')->assertOk()->assertSee('Blog')->assertSee('Categories')->assertSee('Tags')->assertSee('Authors');
    }

    public function test_create_category_generates_slug(): void
    {
        Livewire::test(CreateCategory::class)
            ->fillForm(['name' => 'Getting Started', 'description' => 'Basics', 'seo_title' => 'Start here'])
            ->call('create')
            ->assertHasNoFormErrors();

        $category = Category::query()->sole();
        $this->assertSame('getting-started', $category->slug);
        $this->assertSame('Start here', $category->seo_title);
        $this->assertTrue($category->is_visible);
    }

    public function test_category_slug_must_be_unique(): void
    {
        Category::factory()->create(['slug' => 'guides']);

        Livewire::test(CreateCategory::class)
            ->fillForm(['name' => 'Guides', 'slug' => 'guides'])
            ->call('create')
            ->assertHasFormErrors(['slug' => 'unique']);
    }

    public function test_edit_and_hide_category(): void
    {
        $category = Category::factory()->create();

        Livewire::test(EditCategory::class, ['record' => $category->getRouteKey()])
            ->fillForm(['is_visible' => false, 'seo_description' => 'All about guides'])
            ->call('save')
            ->assertHasNoFormErrors();

        $category->refresh();
        $this->assertFalse($category->is_visible);
        $this->assertSame('All about guides', $category->seo_description);

        Livewire::test(ListCategories::class)
            ->filterTable('is_visible', false)
            ->assertCanSeeTableRecords([$category]);
    }

    public function test_manage_tags_in_modals(): void
    {
        Livewire::test(ManageTags::class)
            ->callAction('create', ['name' => 'Search Engines'])
            ->assertHasNoFormErrors();

        $tag = Tag::query()->sole();
        $this->assertSame('search-engines', $tag->slug);

        Livewire::test(ManageTags::class)
            ->callAction(TestAction::make(DeleteAction::class)->table($tag));

        $this->assertModelMissing($tag);
    }

    public function test_create_author_with_social_links_and_user(): void
    {
        Livewire::test(CreateAuthor::class)
            ->fillForm([
                'name' => 'Jane Writer',
                'job_title' => 'Founder',
                'user_id' => $this->admin->id,
                'social' => ['x' => 'https://x.com/jane', 'linkedin' => 'https://linkedin.com/in/jane'],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $author = Author::query()->sole();
        $this->assertSame('jane-writer', $author->slug);
        $this->assertSame('https://x.com/jane', $author->social['x']);
        $this->assertTrue($author->user->is($this->admin));
    }

    public function test_author_social_links_must_be_urls(): void
    {
        $author = Author::factory()->create();

        Livewire::test(EditAuthor::class, ['record' => $author->getRouteKey()])
            ->fillForm(['social' => ['x' => 'not a url']])
            ->call('save')
            ->assertHasFormErrors(['social.x' => 'url']);
    }

    public function test_authorize_callback_restricts_the_blog(): void
    {
        BlogPlugin::current()->authorize(fn (?User $user) => $user?->email === 'editor@example.com');

        $this->get('/admin/blog/categories')->assertForbidden();
        $this->get('/admin/blog/tags')->assertForbidden();
        $this->get('/admin/blog/authors')->assertForbidden();

        $this->flushSession()->actingAs(User::admin(['email' => 'editor@example.com']));

        $this->get('/admin/blog/categories')->assertOk();
    }

    public function test_users_who_cannot_use_the_panel_are_refused(): void
    {
        $this->actingAs(User::query()->create(['name' => 'Customer', 'email' => 'c@example.com', 'password' => 'password']));

        $this->get('/admin/blog/categories')->assertForbidden();
    }

    public function test_guests_are_sent_to_login(): void
    {
        auth()->logout();

        $this->get('/admin/blog/categories')->assertRedirect('/admin/login');
    }
}
