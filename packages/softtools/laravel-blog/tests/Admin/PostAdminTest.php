<?php

namespace SoftTools\Blog\Tests\Admin;

use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use SoftTools\Blog\Filament\Resources\Posts\Pages\CreatePost;
use SoftTools\Blog\Filament\Resources\Posts\Pages\EditPost;
use SoftTools\Blog\Filament\Resources\Posts\Pages\ListPosts;
use SoftTools\Blog\Models\Author;
use SoftTools\Blog\Models\Category;
use SoftTools\Blog\Models\Post;
use SoftTools\Blog\Models\Tag;
use SoftTools\Blog\Tests\Fixtures\User;
use SoftTools\Blog\Tests\TestCase;

class PostAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::admin());
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_pages_render(): void
    {
        $post = Post::factory()->create();

        $this->get('/admin/blog/posts')->assertOk()->assertSee($post->title);
        $this->get('/admin/blog/posts/create')->assertOk();
        $this->get("/admin/blog/posts/{$post->id}/edit")->assertOk();
        $this->get('/admin')->assertSee('Posts');
    }

    public function test_create_draft_with_taxonomy_seo_and_faq(): void
    {
        $category = Category::factory()->create();
        $tags = Tag::factory()->count(2)->create();
        $author = Author::factory()->create();

        Livewire::test(CreatePost::class)
            ->assertSchemaStateSet(['author_id' => $author->id])
            ->fillForm([
                'title' => 'How to organise ChatGPT chats',
                'excerpt' => 'A quick guide.',
                'body' => "## Step one\n\nDo the thing.",
                'category_id' => $category->id,
                'tags' => $tags->pluck('id')->all(),
                'seo_title' => 'Organise ChatGPT chats',
                'noindex' => false,
                'faq' => [
                    ['question' => 'Is it free?', 'answer' => 'Yes.'],
                ],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $post = Post::query()->sole();
        $this->assertSame('how-to-organise-chatgpt-chats', $post->slug);
        $this->assertNull($post->published_at, 'No publish date means draft.');
        $this->assertTrue($post->category->is($category));
        $this->assertTrue($post->author->is($author));
        $this->assertEqualsCanonicalizing($tags->pluck('id')->all(), $post->tags->pluck('id')->all());
        $this->assertSame([['question' => 'Is it free?', 'answer' => 'Yes.']], $post->faqItems());
        $this->assertSame('Organise ChatGPT chats', $post->seoTitle());
    }

    public function test_title_is_required_and_slug_unique(): void
    {
        Post::factory()->create(['slug' => 'taken']);

        Livewire::test(CreatePost::class)
            ->fillForm(['title' => '', 'slug' => 'taken'])
            ->call('create')
            ->assertHasFormErrors(['title' => 'required', 'slug' => 'unique']);
    }

    public function test_featured_image_upload_requires_alt_text(): void
    {
        Storage::fake('public');

        Livewire::test(CreatePost::class)
            ->fillForm([
                'title' => 'With image',
                'featured_image' => $this->fakeImage(),
                'featured_image_alt' => '',
            ])
            ->call('create')
            ->assertHasFormErrors(['featured_image_alt' => 'required']);

        Livewire::test(CreatePost::class)
            ->fillForm([
                'title' => 'With image',
                'featured_image' => $this->fakeImage(),
                'featured_image_alt' => 'A tidy folder tree',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $post = Post::query()->sole();
        $this->assertStringStartsWith('blog/featured/', $post->featured_image);
        Storage::disk('public')->assertExists($post->featured_image);
    }

    private function fakeImage(): UploadedFile
    {
        // Not ->image(): that needs the GD extension, which CI and dev machines may lack.
        return UploadedFile::fake()->create('cover.jpg', 120, 'image/jpeg');
    }

    public function test_schedule_from_the_edit_form(): void
    {
        $post = Post::factory()->draft()->create();
        $when = now()->addDays(3)->startOfMinute();

        Livewire::test(EditPost::class, ['record' => $post->getRouteKey()])
            ->fillForm(['published_at' => $when->toDateTimeString()])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertTrue($post->fresh()->published_at->equalTo($when));
        $this->assertSame('scheduled', $post->fresh()->status()->value);
    }

    public function test_tabs_split_posts_by_status(): void
    {
        $published = Post::factory()->create();
        $scheduled = Post::factory()->scheduled()->create();
        $draft = Post::factory()->draft()->create();

        Livewire::test(ListPosts::class)
            ->assertCanSeeTableRecords([$published, $scheduled, $draft])
            ->set('activeTab', 'drafts')
            ->assertCanSeeTableRecords([$draft])
            ->assertCanNotSeeTableRecords([$published, $scheduled])
            ->set('activeTab', 'scheduled')
            ->assertCanSeeTableRecords([$scheduled])
            ->assertCanNotSeeTableRecords([$published, $draft]);
    }

    public function test_filter_by_status_and_category(): void
    {
        $category = Category::factory()->create();
        $inCategory = Post::factory()->create(['category_id' => $category->id]);
        $other = Post::factory()->create();
        $draft = Post::factory()->draft()->create(['category_id' => $category->id]);

        Livewire::test(ListPosts::class)
            ->filterTable('category', $category->id)
            ->assertCanSeeTableRecords([$inCategory, $draft])
            ->assertCanNotSeeTableRecords([$other])
            ->filterTable('status', 'published')
            ->assertCanSeeTableRecords([$inCategory])
            ->assertCanNotSeeTableRecords([$draft]);
    }

    public function test_bulk_publish_keeps_existing_publish_dates(): void
    {
        $live = Post::factory()->create(['published_at' => now()->subMonth()->startOfMinute()]);
        $originalDate = $live->published_at;
        $draft = Post::factory()->draft()->create();
        $scheduled = Post::factory()->scheduled()->create();

        Livewire::test(ListPosts::class)
            ->callTableBulkAction('publish', [$live, $draft, $scheduled]);

        $this->assertTrue($live->fresh()->published_at->equalTo($originalDate));
        $this->assertTrue($draft->fresh()->isPublished());
        $this->assertTrue($scheduled->fresh()->isPublished());
    }

    public function test_bulk_schedule_and_unpublish(): void
    {
        $posts = Post::factory()->count(2)->draft()->create();
        $when = now()->addWeek()->startOfMinute();

        Livewire::test(ListPosts::class)
            ->callTableBulkAction('schedule', $posts, ['published_at' => $when->toDateTimeString()])
            ->assertHasNoFormErrors();

        $posts->each(fn (Post $post) => $this->assertTrue($post->fresh()->published_at->equalTo($when)));

        Livewire::test(ListPosts::class)
            ->callTableBulkAction('schedule', $posts, ['published_at' => now()->subDay()->toDateTimeString()])
            ->assertHasFormErrors(['published_at']);

        Livewire::test(ListPosts::class)
            ->callTableBulkAction('unpublish', $posts);

        $posts->each(fn (Post $post) => $this->assertNull($post->fresh()->published_at));
    }
}
