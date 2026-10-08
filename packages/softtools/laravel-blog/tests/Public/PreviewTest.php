<?php

namespace SoftTools\Blog\Tests\Public;

use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use SoftTools\Blog\Filament\Resources\Posts\Pages\EditPost;
use SoftTools\Blog\Filament\Resources\Posts\Pages\ListPosts;
use SoftTools\Blog\Models\Post;
use SoftTools\Blog\Tests\Fixtures\User;
use SoftTools\Blog\Tests\TestCase;

class PreviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_signed_link_previews_a_draft_without_signing_in(): void
    {
        $post = Post::factory()->draft()->create(['title' => 'Work in progress', 'slug' => 'wip']);

        $this->get($post->previewUrl())
            ->assertOk()
            ->assertSee('<h1 class="blog-article__title">Work in progress</h1>', false)
            ->assertSee('This draft is not published.')
            ->assertSee('href="'.url("/admin/blog/posts/{$post->id}/edit").'"', false)
            ->assertSee('<meta name="robots" content="noindex,nofollow">', false)
            ->assertDontSee('rel="canonical"', false)
            ->assertDontSee('application/ld+json', false);

        $this->get('/blog/wip')->assertNotFound();
    }

    public function test_scheduled_posts_say_when_they_go_live(): void
    {
        $post = Post::factory()->create(['published_at' => '2030-01-02 09:30:00']);

        $this->get($post->previewUrl())->assertOk()->assertSee('Scheduled for 2 Jan 2030, 09:30.');
    }

    public function test_unsigned_tampered_and_expired_links_are_rejected(): void
    {
        $post = Post::factory()->draft()->create();
        $other = Post::factory()->draft()->create();

        $this->get("/blog/preview/{$post->id}")->assertForbidden();

        $tampered = str_replace("/preview/{$post->id}?", "/preview/{$other->id}?", $post->previewUrl());
        $this->get($tampered)->assertForbidden();

        $url = $post->previewUrl(minutes: 30);
        $this->travel(31)->minutes();
        $this->get($url)->assertForbidden();
    }

    public function test_preview_of_a_published_post_redirects_to_it(): void
    {
        $post = Post::factory()->create();

        $this->get($post->previewUrl())->assertRedirect($post->url());
    }

    public function test_preview_links_expire_after_the_configured_time(): void
    {
        config(['blog.preview_expires' => 10]);
        $url = Post::factory()->draft()->create()->previewUrl();

        $this->travel(11)->minutes();
        $this->get($url)->assertForbidden();
    }

    public function test_admin_can_open_a_preview_or_the_live_post(): void
    {
        $this->actingAs(User::admin());
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $this->freezeTime();

        $draft = Post::factory()->draft()->create();
        $live = Post::factory()->create();

        Livewire::test(EditPost::class, ['record' => $draft->getRouteKey()])
            ->assertActionHasLabel('preview', 'Preview')
            ->assertActionHasUrl('preview', $draft->previewUrl())
            ->assertActionShouldOpenUrlInNewTab('preview');

        Livewire::test(EditPost::class, ['record' => $live->getRouteKey()])
            ->assertActionHasLabel('preview', 'View post')
            ->assertActionHasUrl('preview', $live->url());

        Livewire::test(ListPosts::class)
            ->assertActionHasUrl(TestAction::make('preview')->table($draft), $draft->previewUrl());
    }
}
