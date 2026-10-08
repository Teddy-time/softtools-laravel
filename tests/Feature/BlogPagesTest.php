<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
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

    public function test_nav_and_footer_link_to_the_blog(): void
    {
        $this->get('/faq')->assertOk()->assertSee('href="'.route('blog.index').'"', false);
    }
}
