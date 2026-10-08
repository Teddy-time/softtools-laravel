<?php

namespace SoftTools\Blog\Tests\Public;

use Illuminate\Foundation\Testing\RefreshDatabase;
use SoftTools\Blog\Models\Author;
use SoftTools\Blog\Models\Category;
use SoftTools\Blog\Models\Post;
use SoftTools\Blog\Models\Tag;
use SoftTools\Blog\Tests\TestCase;

class ArchivePagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_archive_lists_only_its_published_posts(): void
    {
        $guides = Category::factory()->create([
            'name' => 'Guides',
            'slug' => 'guides',
            'description' => 'Step-by-step guides.',
            'seo_title' => 'ChatGPT guides',
            'seo_description' => 'Guides for ChatGPT users.',
        ]);
        Post::factory()->create(['title' => 'In guides', 'category_id' => $guides->id]);
        Post::factory()->draft()->create(['title' => 'Draft in guides', 'category_id' => $guides->id]);
        Post::factory()->create(['title' => 'Elsewhere']);

        $this->get('/blog/category/guides')
            ->assertOk()
            ->assertSee('<title>ChatGPT guides | Test Site</title>', false)
            ->assertSee('<meta name="description" content="Guides for ChatGPT users.">', false)
            ->assertSee('<h1 class="blog-hero__title">Guides</h1>', false)
            ->assertSee('Step-by-step guides.')
            ->assertSee('In guides')
            ->assertDontSee('Draft in guides')
            ->assertDontSee('Elsewhere');
    }

    public function test_hidden_and_unknown_categories_are_not_found(): void
    {
        Category::factory()->hidden()->create(['slug' => 'internal']);

        $this->get('/blog/category/internal')->assertNotFound();
        $this->get('/blog/category/nope')->assertNotFound();
    }

    public function test_hidden_categories_are_not_linked(): void
    {
        $hidden = Category::factory()->hidden()->create(['name' => 'Internal']);
        $visible = Category::factory()->create(['name' => 'Guides']);
        Post::factory()->create(['category_id' => $hidden->id, 'slug' => 'hidden-cat']);
        Post::factory()->create(['category_id' => $visible->id]);

        $this->get('/blog')
            ->assertOk()
            ->assertSee('href="'.$visible->url().'"', false)
            ->assertSee('<span class="blog-card__category">Internal</span>', false);

        $this->get('/blog/hidden-cat')->assertOk()->assertSee('<span>Internal</span>', false);
    }

    public function test_tag_archive_lists_tagged_posts(): void
    {
        $tag = Tag::factory()->create(['name' => 'productivity', 'slug' => 'productivity']);
        $tagged = Post::factory()->create(['title' => 'Tagged post']);
        $tagged->tags()->attach($tag);
        Post::factory()->create(['title' => 'Untagged post']);

        $this->get('/blog/tag/productivity')
            ->assertOk()
            ->assertSee('<title>Articles tagged productivity | Test Site</title>', false)
            ->assertSee('#productivity')
            ->assertSee('Tagged post')
            ->assertDontSee('Untagged post');

        $this->get('/blog/tag/nope')->assertNotFound();
    }

    public function test_author_archive_shows_the_profile_and_posts(): void
    {
        $author = Author::factory()->create([
            'name' => 'Jane Writer',
            'slug' => 'jane',
            'job_title' => 'Editor',
            'bio' => 'Writes the guides.',
            'website' => 'https://jane.example',
        ]);
        Post::factory()->create(['title' => 'By Jane', 'author_id' => $author->id]);
        Post::factory()->create(['title' => 'By someone else']);

        $this->get('/blog/author/jane')
            ->assertOk()
            ->assertSee('<title>Jane Writer | Test Site</title>', false)
            ->assertSee('<meta name="description" content="Writes the guides.">', false)
            ->assertSee('Editor')
            ->assertSee('href="https://jane.example"', false)
            ->assertSee('By Jane')
            ->assertDontSee('By someone else');

        $this->get('/blog/author/nope')->assertNotFound();
    }

    public function test_post_page_links_its_category_tags_and_author(): void
    {
        $category = Category::factory()->create();
        $author = Author::factory()->create(['bio' => 'Bio.']);
        $tag = Tag::factory()->create();
        $post = Post::factory()->create(['slug' => 'linked', 'category_id' => $category->id, 'author_id' => $author->id]);
        $post->tags()->attach($tag);

        $this->get('/blog/linked')
            ->assertOk()
            ->assertSee('href="'.$category->url().'"', false)
            ->assertSee('href="'.$tag->url().'"', false)
            ->assertSee('href="'.$author->url().'"', false);
    }

    public function test_search_matches_every_word_and_is_not_indexed(): void
    {
        Post::factory()->create(['title' => 'Organise ChatGPT folders']);
        Post::factory()->create(['title' => 'Unrelated', 'excerpt' => 'Mentions ChatGPT only.']);
        Post::factory()->create(['title' => 'Sorting', 'body' => 'How to sort folders in ChatGPT.']);
        Post::factory()->draft()->create(['title' => 'Draft about ChatGPT folders']);

        $this->get('/blog?q='.urlencode('chatgpt folders'))
            ->assertOk()
            ->assertSee('<title>Search: chatgpt folders | Test Site</title>', false)
            ->assertSee('<meta name="robots" content="noindex,follow">', false)
            ->assertSee('Organise ChatGPT folders')
            ->assertSee('Sorting')
            ->assertDontSee('Unrelated')
            ->assertDontSee('Draft about')
            ->assertSee('value="chatgpt folders"', false);
    }

    public function test_search_with_no_matches_says_so(): void
    {
        Post::factory()->create(['title' => 'Something']);

        $this->get('/blog?q=zzz')->assertOk()->assertSee('No articles match your search.')->assertDontSee('Something');
    }

    public function test_search_ignores_like_wildcards(): void
    {
        Post::factory()->create(['title' => 'Anything']);

        $this->get('/blog?q=%25')->assertOk()->assertSee('Anything')->assertDontSee('noindex', false);
    }

    public function test_search_can_be_disabled(): void
    {
        config(['blog.search' => false]);
        Post::factory()->create(['title' => 'Visible post']);

        $this->get('/blog?q=zzz')
            ->assertOk()
            ->assertSee('Visible post')
            ->assertDontSee('role="search"', false);
    }
}
