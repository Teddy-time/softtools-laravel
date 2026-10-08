<?php

namespace SoftTools\Blog\Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use SoftTools\Blog\Enums\PostStatus;
use SoftTools\Blog\Models\Author;
use SoftTools\Blog\Models\Category;
use SoftTools\Blog\Models\Post;
use SoftTools\Blog\Models\Tag;
use SoftTools\Blog\Tests\Fixtures\User;

class PostModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_publishing_state_comes_from_published_at(): void
    {
        $published = Post::factory()->create();
        $draft = Post::factory()->draft()->create();
        $scheduled = Post::factory()->scheduled()->create();

        $this->assertSame(PostStatus::Published, $published->status());
        $this->assertSame(PostStatus::Draft, $draft->status());
        $this->assertSame(PostStatus::Scheduled, $scheduled->status());

        $this->assertSame([$published->id], Post::query()->published()->pluck('id')->all());
        $this->assertSame([$draft->id], Post::query()->drafts()->pluck('id')->all());
        $this->assertSame([$scheduled->id], Post::query()->scheduled()->pluck('id')->all());
    }

    public function test_scheduled_post_goes_live_without_a_job(): void
    {
        $post = Post::factory()->create(['published_at' => now()->addHour()]);
        $this->assertFalse(Post::query()->published()->whereKey($post->id)->exists());

        $this->travel(2)->hours();

        $this->assertTrue(Post::query()->published()->whereKey($post->id)->exists());
        $this->assertTrue($post->fresh()->isPublished());
    }

    public function test_listing_order_follows_config(): void
    {
        $older = Post::factory()->create(['published_at' => now()->subDays(3)]);
        $newer = Post::factory()->create(['published_at' => now()->subDay()]);
        Post::factory()->draft()->create();

        $this->assertSame([$newer->id, $older->id], Post::query()->forListing()->pluck('id')->all());

        config(['blog.sort.direction' => 'asc']);

        $this->assertSame([$older->id, $newer->id], Post::query()->forListing()->pluck('id')->all());
    }

    public function test_slugs_are_generated_and_kept_unique(): void
    {
        $first = Post::factory()->create(['title' => 'Hello World!']);
        $second = Post::factory()->create(['title' => 'Hello World']);
        $custom = Post::factory()->create(['title' => 'Anything', 'slug' => 'My Custom Slug']);

        $this->assertSame('hello-world', $first->slug);
        $this->assertSame('hello-world-2', $second->slug);
        $this->assertSame('my-custom-slug', $custom->slug);

        $first->update(['title' => 'Renamed']);
        $this->assertSame('hello-world', $first->fresh()->slug, 'Existing slugs stay put so links keep working.');

        $this->assertSame('guides', Category::query()->create(['name' => 'Guides'])->slug);
        $this->assertSame('laravel', Tag::query()->create(['name' => 'Laravel'])->slug);
        $this->assertSame('jane-doe', Author::query()->create(['name' => 'Jane Doe'])->slug);
    }

    public function test_reading_time_and_summary(): void
    {
        $post = Post::factory()->make([
            'excerpt' => null,
            'body' => '## Title'."\n\n".str_repeat('word ', 450),
        ]);

        $this->assertSame(3, $post->readingTime());
        $this->assertStringStartsWith('Title word word', $post->summary());
        $this->assertLessThanOrEqual(163, mb_strlen($post->summary()));

        $post->excerpt = 'A short excerpt.';
        $this->assertSame('A short excerpt.', $post->summary());
        $this->assertSame(1, Post::factory()->make(['body' => ''])->readingTime());
    }

    public function test_seo_fields_fall_back_to_content(): void
    {
        $post = Post::factory()->make(['title' => 'Post title', 'excerpt' => 'Excerpt text']);

        $this->assertSame('Post title', $post->seoTitle());
        $this->assertSame('Excerpt text', $post->seoDescription());

        $post->fill(['seo_title' => 'SEO title', 'seo_description' => 'SEO description']);

        $this->assertSame('SEO title', $post->seoTitle());
        $this->assertSame('SEO description', $post->seoDescription());
    }

    public function test_table_of_contents_lists_h2_and_h3_headings(): void
    {
        $post = Post::factory()->make(['body' => "# Ignored\n\n## Getting started\n\ntext\n\n### Install & configure\n\ntext\n\n#### Too deep"]);

        $this->assertSame([
            ['level' => 2, 'id' => 'getting-started', 'text' => 'Getting started'],
            ['level' => 3, 'id' => 'install-configure', 'text' => 'Install & configure'],
        ], $post->tableOfContents());
    }

    public function test_related_posts_share_category_or_tags_and_are_published(): void
    {
        $category = Category::factory()->create();
        $tag = Tag::factory()->create();

        $post = Post::factory()->create(['category_id' => $category->id]);
        $post->tags()->attach($tag);

        $sameCategory = Post::factory()->create(['category_id' => $category->id]);
        $sameTag = Post::factory()->create();
        $sameTag->tags()->attach($tag);
        Post::factory()->create();
        Post::factory()->draft()->create(['category_id' => $category->id]);

        $related = $post->related()->pluck('id')->sort()->values()->all();

        $this->assertSame(collect([$sameCategory->id, $sameTag->id])->sort()->values()->all(), $related);
        $this->assertCount(0, Post::factory()->create()->related());
    }

    public function test_faq_items_skip_incomplete_rows(): void
    {
        $post = Post::factory()->make(['faq' => [
            ['question' => 'Is it free?', 'answer' => 'Yes.'],
            ['question' => 'No answer', 'answer' => ''],
            'garbage',
        ]]);

        $this->assertSame([['question' => 'Is it free?', 'answer' => 'Yes.']], $post->faqItems());
    }

    public function test_image_urls_use_the_blog_disk(): void
    {
        Storage::fake('public');

        $post = Post::factory()->make(['featured_image' => 'blog/featured/cover.jpg']);

        $this->assertStringEndsWith('blog/featured/cover.jpg', $post->featuredImageUrl());
        $this->assertSame('https://cdn.example.com/a.jpg', Post::publicUrl('https://cdn.example.com/a.jpg'));
        $this->assertNull(Post::factory()->make(['featured_image' => null])->featuredImageUrl());
    }

    public function test_author_links_to_a_user_and_profiles(): void
    {
        $user = User::admin();
        $author = Author::factory()->create([
            'user_id' => $user->id,
            'website' => 'https://jane.example.com',
            'social' => ['x' => 'https://x.com/jane', 'github' => 'not a url'],
        ]);

        $this->assertTrue($author->user->is($user));
        $this->assertSame(['https://jane.example.com', 'https://x.com/jane'], $author->profileUrls());
    }

    public function test_deleting_a_category_or_author_keeps_their_posts(): void
    {
        $category = Category::factory()->create();
        $author = Author::factory()->create();
        $post = Post::factory()->create(['category_id' => $category->id, 'author_id' => $author->id]);

        $category->delete();
        $author->delete();

        $post->refresh();
        $this->assertNull($post->category_id);
        $this->assertNull($post->author_id);
    }

    public function test_deleting_a_post_or_tag_clears_the_pivot(): void
    {
        $post = Post::factory()->create();
        $kept = Post::factory()->create();
        $tag = Tag::factory()->create();
        $post->tags()->attach($tag);
        $kept->tags()->attach($tag);

        $post->delete();
        $this->assertSame(1, $tag->posts()->count());

        $tag->delete();
        $this->assertSame(0, $kept->tags()->count());
    }
}
