<?php

namespace SoftTools\Blog\Tests\Public;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use SoftTools\Blog\Models\Author;
use SoftTools\Blog\Models\Category;
use SoftTools\Blog\Models\Post;
use SoftTools\Blog\Models\Tag;
use SoftTools\Blog\Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    public function test_standalone_post_page_prints_full_meta_tags(): void
    {
        $category = Category::factory()->create(['name' => 'Guides']);
        $post = Post::factory()->create([
            'title' => 'Organise your chats',
            'slug' => 'organise',
            'excerpt' => 'The short version.',
            'featured_image' => 'blog/featured/cover.jpg',
            'featured_image_alt' => 'A tidy sidebar',
            'category_id' => $category->id,
            'published_at' => '2026-09-01 10:00:00',
        ]);
        $post->tags()->attach(Tag::factory()->create(['name' => 'productivity']));

        $this->get('/blog/organise')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="'.url('/blog/organise').'">', false)
            ->assertSee('<meta property="og:type" content="article">', false)
            ->assertSee('<meta property="og:title" content="Organise your chats | Test Site">', false)
            ->assertSee('<meta property="og:url" content="'.url('/blog/organise').'">', false)
            ->assertSee('<meta property="og:image" content="'.url('/storage/blog/featured/cover.jpg').'">', false)
            ->assertSee('<meta property="og:image:alt" content="A tidy sidebar">', false)
            ->assertSee('<meta name="twitter:card" content="summary_large_image">', false)
            ->assertSee('<meta property="article:published_time" content="2026-09-01T10:00:00+00:00">', false)
            ->assertSee('<meta property="article:section" content="Guides">', false)
            ->assertSee('<meta property="article:tag" content="productivity">', false);
    }

    public function test_post_page_has_blog_posting_breadcrumb_and_faq_schema(): void
    {
        $category = Category::factory()->create(['name' => 'Guides']);
        $author = Author::factory()->create(['name' => 'Jane Writer', 'job_title' => 'Editor', 'avatar' => null, 'website' => 'https://jane.example', 'social' => null]);
        Post::factory()->create([
            'title' => 'Organise your chats',
            'slug' => 'organise',
            'category_id' => $category->id,
            'author_id' => $author->id,
            'faq' => [['question' => 'Does it sync?', 'answer' => 'Yes.']],
        ]);
        config(['blog.site.logo' => '/logo.png']);

        $graph = $this->graph($this->get('/blog/organise'));

        $posting = $graph['BlogPosting'];
        $this->assertSame('Organise your chats', $posting['headline']);
        $this->assertSame(url('/blog/organise'), $posting['mainEntityOfPage']);
        $this->assertSame('Guides', $posting['articleSection']);
        $this->assertSame(['@type' => 'Person', 'name' => 'Jane Writer', 'url' => $author->url(), 'jobTitle' => 'Editor', 'sameAs' => ['https://jane.example']], $posting['author']);
        $this->assertSame(url('/logo.png'), $posting['publisher']['logo']['url']);
        $this->assertArrayHasKey('datePublished', $posting);
        $this->assertArrayHasKey('dateModified', $posting);

        $this->assertSame(
            ['Home', 'Blog', 'Guides', 'Organise your chats'],
            array_column($graph['BreadcrumbList']['itemListElement'], 'name'),
        );

        $this->assertSame('Does it sync?', $graph['FAQPage']['mainEntity'][0]['name']);
        $this->assertSame('Yes.', $graph['FAQPage']['mainEntity'][0]['acceptedAnswer']['text']);
    }

    public function test_canonical_override_is_used_everywhere(): void
    {
        Post::factory()->create(['slug' => 'syndicated', 'canonical_url' => 'https://medium.example/original']);

        $response = $this->get('/blog/syndicated')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="https://medium.example/original">', false);

        $this->assertSame('https://medium.example/original', $this->graph($response)['BlogPosting']['url']);
    }

    public function test_noindex_post_has_no_structured_data(): void
    {
        Post::factory()->create(['slug' => 'private', 'noindex' => true]);

        $this->get('/blog/private')
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex,follow">', false)
            ->assertDontSee('application/ld+json', false);
    }

    public function test_listing_pages_are_self_canonical_per_page(): void
    {
        config(['blog.per_page' => 1]);
        Post::factory()->count(2)->create();

        $this->get('/blog')->assertSee('<link rel="canonical" href="'.url('/blog').'">', false);
        $this->get('/blog?page=2&utm_source=x')->assertSee('<link rel="canonical" href="'.url('/blog?page=2').'">', false);
    }

    public function test_index_has_blog_schema_listing_its_posts(): void
    {
        $post = Post::factory()->create(['title' => 'First']);

        $graph = $this->graph($this->get('/blog'));

        $this->assertSame('Blog', $graph['Blog']['name']);
        $this->assertSame($post->url(), $graph['Blog']['blogPost'][0]['url']);
        $this->assertSame(['Home', 'Blog'], array_column($graph['BreadcrumbList']['itemListElement'], 'name'));
    }

    public function test_archives_have_collection_and_profile_schema(): void
    {
        Category::factory()->create(['name' => 'Guides', 'slug' => 'guides']);
        Author::factory()->create(['name' => 'Jane', 'slug' => 'jane']);

        $category = $this->graph($this->get('/blog/category/guides'));
        $this->assertSame('Guides', $category['CollectionPage']['name']);
        $this->assertSame(['Home', 'Blog', 'Guides'], array_column($category['BreadcrumbList']['itemListElement'], 'name'));

        $author = $this->graph($this->get('/blog/author/jane'));
        $this->assertSame('Jane', $author['ProfilePage']['mainEntity']['name']);
    }

    public function test_search_pages_have_no_canonical_or_schema(): void
    {
        Post::factory()->create(['title' => 'Findable']);

        $this->get('/blog?q=findable')
            ->assertOk()
            ->assertDontSee('rel="canonical"', false)
            ->assertDontSee('application/ld+json', false);
    }

    public function test_structured_data_cannot_break_out_of_its_script_tag(): void
    {
        Post::factory()->create(['slug' => 'xss', 'title' => '</script><script>alert(1)</script>']);

        $this->assertStringNotContainsString('</script><script>alert(1)', $this->get('/blog/xss')->getContent());
    }

    public function test_host_layout_in_sections_mode_only_adds_what_the_host_cannot(): void
    {
        $this->useHostLayout();
        config([
            'blog.layout.sections.canonical' => 'page_canonical',
            'blog.layout.schema_stack' => 'host_scripts',
        ]);
        Post::factory()->create(['slug' => 'hosted']);

        $response = $this->get('/blog/hosted')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="'.url('/blog/hosted').'">', false)
            ->assertSee('article:published_time', false)
            ->assertDontSee('og:title', false);

        $content = $response->getContent();
        $this->assertSame(1, substr_count($content, 'rel="canonical"'));
        $this->assertGreaterThan(strpos($content, '<div id="host-shell">'), strpos($content, 'application/ld+json'));
    }

    public function test_host_layout_in_package_mode_gets_the_blog_meta_tags(): void
    {
        $this->useHostLayout();
        config(['blog.layout.meta' => 'package']);
        Post::factory()->create(['slug' => 'hosted', 'title' => 'Hosted']);

        $this->get('/blog/hosted')
            ->assertOk()
            ->assertSee('<title>Hosted - Host Site</title>', false)
            ->assertSee('<meta property="og:title" content="Hosted | Test Site">', false)
            ->assertSee('<link rel="canonical" href="'.url('/blog/hosted').'">', false)
            ->assertSee('application/ld+json', false);
    }

    /**
     * The page's JSON-LD nodes keyed by @type.
     *
     * @return array<string, array<string, mixed>>
     */
    protected function graph(TestResponse $response): array
    {
        $response->assertOk();
        preg_match('#<script type="application/ld\+json">(.+?)</script>#s', $response->getContent(), $match);
        $this->assertNotEmpty($match, 'No JSON-LD found.');

        $data = json_decode($match[1], true, flags: JSON_THROW_ON_ERROR);
        $this->assertSame('https://schema.org', $data['@context']);

        return collect($data['@graph'])->keyBy('@type')->all();
    }
}
