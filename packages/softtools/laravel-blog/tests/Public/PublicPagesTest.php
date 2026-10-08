<?php

namespace SoftTools\Blog\Tests\Public;

use Illuminate\Foundation\Testing\RefreshDatabase;
use SoftTools\Blog\Models\Author;
use SoftTools\Blog\Models\Category;
use SoftTools\Blog\Models\Post;
use SoftTools\Blog\Models\Tag;
use SoftTools\Blog\Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_lists_published_posts_newest_first(): void
    {
        $older = Post::factory()->create(['title' => 'Older post', 'published_at' => now()->subDays(5)]);
        $newer = Post::factory()->create(['title' => 'Newer post', 'published_at' => now()->subDay()]);
        Post::factory()->draft()->create(['title' => 'Secret draft']);
        Post::factory()->scheduled()->create(['title' => 'Future post']);

        $this->get('/blog')
            ->assertOk()
            ->assertSeeInOrder([$newer->title, $older->title])
            ->assertDontSee('Secret draft')
            ->assertDontSee('Future post')
            ->assertSee($newer->url(), false);
    }

    public function test_index_paginates(): void
    {
        config(['blog.per_page' => 2]);
        Post::factory()->count(3)->sequence(fn ($s) => ['published_at' => now()->subDays($s->index + 1)])->create();

        $this->get('/blog')->assertOk()->assertSee('Page 1 of 2')->assertSee('rel="next"', false);
        $this->get('/blog?page=2')->assertOk()->assertSee('Page 2 of 2')->assertSee('<title>Blog - Page 2 | Test Site</title>', false);
    }

    public function test_index_shows_a_message_when_empty(): void
    {
        $this->get('/blog')->assertOk()->assertSee('No articles yet');
    }

    public function test_post_page_shows_the_article(): void
    {
        $category = Category::factory()->create(['name' => 'Guides']);
        $author = Author::factory()->create(['name' => 'Jane Writer', 'bio' => 'Writes the guides.']);
        $post = Post::factory()->create([
            'title' => 'Organise your chats',
            'excerpt' => 'The short version.',
            'body' => "## First step\n\nOpen the **sidebar**.\n\n## Second step\n\nDrag a chat.",
            'category_id' => $category->id,
            'author_id' => $author->id,
            'faq' => [['question' => 'Does it sync?', 'answer' => 'Yes, across devices.']],
        ]);
        $post->tags()->attach(Tag::factory()->create(['name' => 'productivity']));
        $related = Post::factory()->create(['title' => 'Another guide', 'category_id' => $category->id]);

        $this->get('/blog/organise-your-chats')
            ->assertOk()
            ->assertSee('<title>Organise your chats | Test Site</title>', false)
            ->assertSee('<meta name="description" content="The short version.">', false)
            ->assertSee('<h1 class="blog-article__title">Organise your chats</h1>', false)
            ->assertSee('<strong>sidebar</strong>', false)
            ->assertSee('href="#first-step"', false)
            ->assertSee('Does it sync?')
            ->assertSee('#productivity')
            ->assertSee('By Jane Writer')
            ->assertSee('Writes the guides.')
            ->assertSee('Guides')
            ->assertSee($related->title)
            ->assertSee('min read');
    }

    public function test_drafts_scheduled_and_unknown_posts_are_not_found(): void
    {
        Post::factory()->draft()->create(['slug' => 'draft']);
        Post::factory()->scheduled()->create(['slug' => 'later']);

        $this->get('/blog/draft')->assertNotFound();
        $this->get('/blog/later')->assertNotFound();
        $this->get('/blog/nope')->assertNotFound();
    }

    public function test_user_content_is_escaped(): void
    {
        Post::factory()->create([
            'title' => '<script>alert(1)</script> Title',
            'slug' => 'xss',
            'body' => '<img src=x onerror=alert(1)> body',
        ]);

        $response = $this->get('/blog/xss')->assertOk();

        $this->assertStringNotContainsString('<script>alert(1)</script>', $response->getContent());
        $this->assertStringNotContainsString('onerror', $response->getContent());
    }

    public function test_standalone_layout_inlines_styles_until_they_are_published(): void
    {
        $this->get('/blog')
            ->assertOk()
            ->assertSee('<!DOCTYPE html>', false)
            ->assertSee('<body class="blog-standalone">', false)
            ->assertSee('--blog-accent', false)
            ->assertSee('<div class="blog">', false);
    }

    public function test_theme_overrides_css_variables(): void
    {
        config(['blog.theme' => ['accent' => '#ff0000', 'offset-top' => '8rem', 'bad name' => 'x', 'font' => 'x;}body{color:red']]);

        $this->get('/blog')
            ->assertOk()
            ->assertSee('<style>.blog{--blog-accent:#ff0000;--blog-offset-top:8rem;--blog-font:xbodycolor:red}</style>', false);
    }

    public function test_host_layout_mode_fills_the_host_sections(): void
    {
        $this->useHostLayout();
        Post::factory()->create(['title' => 'Hosted post', 'slug' => 'hosted', 'excerpt' => 'Inside the host.']);

        $this->get('/blog/hosted')
            ->assertOk()
            ->assertSee('<title>Hosted post - Host Site</title>', false)
            ->assertSee('<meta name="description" content="Inside the host.">', false)
            ->assertSee('<div id="host-shell">', false)
            ->assertSee('Host navigation')
            ->assertSee('--blog-accent', false)
            ->assertDontSee('<body class="blog-standalone">', false);
    }

    public function test_index_title_and_intro_come_from_config(): void
    {
        config(['blog.index' => ['title' => 'Articles', 'description' => 'Guides and news.']]);

        $this->get('/blog')
            ->assertOk()
            ->assertSee('<title>Articles | Test Site</title>', false)
            ->assertSee('<h1 class="blog-hero__title">Articles</h1>', false)
            ->assertSee('Guides and news.');
    }
}
