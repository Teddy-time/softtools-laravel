<?php

namespace SoftTools\Blog\Tests\Public;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Orchestra\Testbench\Attributes\DefineEnvironment;
use SimpleXMLElement;
use SoftTools\Blog\Blog;
use SoftTools\Blog\Models\Author;
use SoftTools\Blog\Models\Category;
use SoftTools\Blog\Models\Post;
use SoftTools\Blog\Models\Tag;
use SoftTools\Blog\Tests\TestCase;

class FeedAndSitemapTest extends TestCase
{
    use RefreshDatabase;

    protected function disableFeedAndSitemap($app): void
    {
        $app['config']->set('blog.feed.enabled', false);
        $app['config']->set('blog.sitemap.enabled', false);
    }

    public function test_feed_lists_published_indexable_posts_newest_first(): void
    {
        $author = Author::factory()->create(['name' => 'Jane Writer']);
        $older = Post::factory()->create(['title' => 'Older', 'published_at' => now()->subDays(3)]);
        $newer = Post::factory()->create([
            'title' => 'Newer & better',
            'body' => "## Heading\n\nSome **bold** text.",
            'author_id' => $author->id,
            'published_at' => now()->subDay(),
        ]);
        $newer->tags()->attach(Tag::factory()->create(['name' => 'tips']));
        Post::factory()->draft()->create(['title' => 'Draft']);
        Post::factory()->create(['title' => 'Hidden', 'noindex' => true]);

        $response = $this->get('/blog/feed.xml')->assertOk();
        $this->assertStringStartsWith('application/rss+xml', $response->headers->get('Content-Type'));

        $xml = $this->xml($response->getContent());
        $items = $xml->channel->item;

        $this->assertSame('Blog | Test Site', (string) $xml->channel->title);
        $this->assertCount(2, $items);
        $this->assertSame('Newer & better', (string) $items[0]->title);
        $this->assertSame('Older', (string) $items[1]->title);
        $this->assertSame($newer->url(), (string) $items[0]->link);
        $this->assertSame('tips', (string) $items[0]->category);
        $this->assertSame('Jane Writer', (string) $items[0]->children('dc', true)->creator);
        $this->assertStringContainsString('<strong>bold</strong>', (string) $items[0]->children('content', true)->encoded);
        $this->assertSame(route('blog.feed'), (string) $xml->channel->children('atom', true)->link->attributes()->href);
    }

    public function test_feed_is_limited(): void
    {
        config(['blog.feed.limit' => 2]);
        Post::factory()->count(3)->create();

        $this->assertCount(2, $this->xml($this->get('/blog/feed.xml')->getContent())->channel->item);
    }

    public function test_blog_pages_advertise_the_feed(): void
    {
        $this->get('/blog')
            ->assertOk()
            ->assertSee('<link rel="alternate" type="application/rss+xml" title="Blog | Test Site" href="'.route('blog.feed').'">', false);
    }

    public function test_sitemap_lists_indexable_pages_and_archives(): void
    {
        $category = Category::factory()->create();
        $hidden = Category::factory()->hidden()->create();
        $author = Author::factory()->create();
        $tag = Tag::factory()->create();
        $post = Post::factory()->create(['category_id' => $category->id, 'author_id' => $author->id, 'updated_at' => '2026-09-05 12:00:00', 'published_at' => '2026-09-01 12:00:00']);
        $post->tags()->attach($tag);
        Post::factory()->create(['category_id' => $hidden->id]);
        $draft = Post::factory()->draft()->create();
        $noindex = Post::factory()->create(['noindex' => true]);
        $syndicated = Post::factory()->create(['canonical_url' => 'https://elsewhere.example/post']);
        $emptyCategory = Category::factory()->create();

        $response = $this->get('/blog/sitemap.xml')->assertOk();
        $this->assertStringStartsWith('application/xml', $response->headers->get('Content-Type'));

        $locs = [];
        foreach ($this->xml($response->getContent())->url as $url) {
            $locs[(string) $url->loc] = (string) $url->lastmod;
        }

        $this->assertArrayHasKey(route('blog.index'), $locs);
        $this->assertSame('2026-09-05T12:00:00+00:00', $locs[$post->url()]);
        $this->assertArrayHasKey($category->url(), $locs);
        $this->assertArrayHasKey($author->url(), $locs);
        $this->assertArrayHasKey($tag->url(), $locs);

        foreach ([$draft->url(), $noindex->url(), $syndicated->url(), $emptyCategory->url(), route('blog.category', $hidden->slug)] as $excluded) {
            $this->assertArrayNotHasKey($excluded, $locs);
        }
    }

    public function test_sitemap_urls_can_be_merged_into_a_site_sitemap(): void
    {
        $post = Post::factory()->create();

        $urls = app(Blog::class)->sitemapUrls();

        $this->assertContains($post->url(), $urls->pluck('loc'));
        $this->assertSame(['loc', 'lastmod'], array_keys($urls->first()));
    }

    #[DefineEnvironment('disableFeedAndSitemap')]
    public function test_feed_and_sitemap_can_be_disabled(): void
    {
        $this->get('/blog/feed.xml')->assertNotFound();
        $this->get('/blog/sitemap.xml')->assertNotFound();
        $this->get('/blog')->assertOk()->assertDontSee('application/rss+xml', false);
    }

    private function xml(string $content): SimpleXMLElement
    {
        $xml = simplexml_load_string($content);
        $this->assertNotFalse($xml, 'Not valid XML.');

        return $xml;
    }
}
