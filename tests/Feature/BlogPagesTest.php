<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use SoftTools\Blog\Models\Category;
use SoftTools\Blog\Models\Post;
use Tests\TestCase;

class BlogPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_blog_index_renders_inside_the_site_layout(): void
    {
        $post = Post::factory()->create(['title' => 'Folders for ChatGPT, explained']);

        $this->get('/blog')
            ->assertOk()
            ->assertSee('<title>Blog | '.config('seo.site_name').'</title>', false)
            ->assertSee('<meta name="description" content="'.e(config('blog.index.description')).'">', false)
            ->assertSee('id="navbar"', false)
            ->assertSee('<footer', false)
            ->assertSee('/vendor/blog/blog.css', false)
            ->assertSee('--blog-accent:#5d87ff', false)
            ->assertSee($post->title);
    }

    public function test_post_page_fills_the_site_seo_sections(): void
    {
        Post::factory()->create([
            'title' => 'Organise Claude projects',
            'slug' => 'organise-claude-projects',
            'seo_title' => 'How to organise Claude projects',
            'seo_description' => 'Step by step.',
            'featured_image' => 'blog/featured/claude.jpg',
        ]);

        $this->get('/blog/organise-claude-projects')
            ->assertOk()
            ->assertSee('<title>How to organise Claude projects | '.config('seo.site_name').'</title>', false)
            ->assertSee('<meta name="description" content="Step by step.">', false)
            ->assertSee('<meta property="og:type" content="article">', false)
            ->assertSee('/storage/blog/featured/claude.jpg', false)
            ->assertSee('<meta name="robots" content="index,follow">', false);
    }

    public function test_post_page_sets_the_site_canonical_image_alt_and_structured_data(): void
    {
        Post::factory()->create([
            'title' => 'Syndicated guide',
            'slug' => 'syndicated',
            'canonical_url' => 'https://example.com/original?a=1&b=2',
            'featured_image' => 'blog/featured/guide.jpg',
            'featured_image_alt' => 'Folders in the ChatGPT sidebar',
        ]);

        $content = $this->get('/blog/syndicated')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="https://example.com/original?a=1&amp;b=2">', false)
            ->assertSee('<meta property="og:image:alt" content="Folders in the ChatGPT sidebar">', false)
            ->assertSee('<meta property="article:published_time"', false)
            ->assertSee('"@type":"BlogPosting"', false)
            ->assertSee('"@type":"Organization","@id"', false)
            ->getContent();

        $this->assertSame(1, substr_count($content, 'rel="canonical"'));
        $this->assertSame(1, substr_count($content, 'property="og:title"'));
        $this->assertStringContainsString('"logo":{"@type":"ImageObject","url":"'.url('/images/logo.png').'"}', $content);
    }

    public function test_paginated_index_is_self_canonical_in_the_site_layout(): void
    {
        config(['blog.per_page' => 1]);
        Post::factory()->count(2)->create();

        $this->get('/blog?page=2')->assertOk()->assertSee('<link rel="canonical" href="'.url('/blog?page=2').'">', false);
    }

    public function test_noindex_post_tells_search_engines(): void
    {
        Post::factory()->create(['slug' => 'hidden', 'noindex' => true]);

        $this->get('/blog/hidden')->assertOk()->assertSee('<meta name="robots" content="noindex,follow">', false);
    }

    public function test_archives_and_search_render_inside_the_site_layout(): void
    {
        $category = Category::factory()->create(['name' => 'Guides', 'slug' => 'guides']);
        Post::factory()->create(['title' => 'Claude folders guide', 'category_id' => $category->id]);

        $this->get('/blog/category/guides')
            ->assertOk()
            ->assertSee('<title>Guides | '.config('seo.site_name').'</title>', false)
            ->assertSee('Claude folders guide');

        $this->get('/blog?q=claude')
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex,follow">', false)
            ->assertSee('Claude folders guide');
    }

    public function test_draft_preview_renders_inside_the_site_layout_and_is_not_indexed(): void
    {
        $post = Post::factory()->draft()->create(['title' => 'Unreleased guide']);

        $this->get($post->previewUrl())
            ->assertOk()
            ->assertSee('id="navbar"', false)
            ->assertSee('Unreleased guide')
            ->assertSee('<meta name="robots" content="noindex,nofollow">', false);
    }

    public function test_draft_preview_works_through_a_local_https_tunnel(): void
    {
        URL::forceRootUrl('https://tunnel.example');
        $post = Post::factory()->draft()->create(['title' => 'Tunnelled draft']);
        $forwarded = str_replace('https://', 'http://', $post->previewUrl());

        $this->withServerVariables(['REMOTE_ADDR' => '127.0.0.1'])
            ->withHeaders(['X-Forwarded-Proto' => 'https'])
            ->get($forwarded)
            ->assertOk()
            ->assertSee('Tunnelled draft');
    }

    public function test_forwarded_scheme_from_an_untrusted_address_is_ignored(): void
    {
        URL::forceRootUrl('https://tunnel.example');
        $post = Post::factory()->draft()->create();
        $forwarded = str_replace('https://', 'http://', $post->previewUrl());

        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.9'])
            ->withHeaders(['X-Forwarded-Proto' => 'https'])
            ->get($forwarded)
            ->assertForbidden();
    }

    public function test_rss_feed_is_served_and_linked_from_blog_pages(): void
    {
        Post::factory()->create(['title' => 'Feed item']);

        $this->get('/blog')->assertOk()->assertSee('type="application/rss+xml" title="Blog | Softtools AI Folders"', false);
        $this->get('/blog/feed.xml')->assertOk()->assertSee('<title>Feed item</title>', false);
    }

    public function test_nav_and_footer_link_to_the_blog(): void
    {
        $this->get('/faq')->assertOk()->assertSee('href="'.route('blog.index').'"', false);
    }
}
