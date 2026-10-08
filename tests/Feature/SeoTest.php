<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use SoftTools\Blog\Models\Post;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    private const BASE_URL = 'https://www.softtools.dev';

    protected function setUp(): void
    {
        parent::setUp();

        config(['app.url' => self::BASE_URL]);
    }

    public function test_sitemap_lists_every_public_page(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertOk();
        $this->assertStringStartsWith('application/xml', $response->headers->get('Content-Type'));

        $xml = simplexml_load_string($response->getContent());
        $this->assertNotFalse($xml, 'Sitemap is not valid XML.');

        $locs = [];
        foreach ($xml->url as $url) {
            $locs[] = (string) $url->loc;
        }

        $expected = [
            '/', '/features', '/pricing', '/download', '/faq', '/reviews', '/contact',
            '/privacy-policy', '/terms-and-conditions', '/refund-policy',
            '/chatgpt-folders', '/claude-folders', '/gemini-folders',
        ];

        foreach ($expected as $path) {
            $this->assertContains(self::BASE_URL.($path === '/' ? '/' : $path), $locs);
        }

        $this->assertNotContains(self::BASE_URL.'/checkout/success', $locs);
    }

    public function test_sitemap_includes_indexable_blog_posts(): void
    {
        $live = Post::factory()->create(['slug' => 'live-guide']);
        Post::factory()->draft()->create(['slug' => 'draft-guide']);
        Post::factory()->create(['slug' => 'hidden-guide', 'noindex' => true]);

        $content = $this->get('/sitemap.xml')->assertOk()->getContent();

        $this->assertNotFalse(simplexml_load_string($content), 'Sitemap is not valid XML.');
        $this->assertStringContainsString('<loc>'.$live->url().'</loc>', $content);
        $this->assertStringContainsString('<loc>'.route('blog.index').'</loc>', $content);
        $this->assertStringNotContainsString('draft-guide', $content);
        $this->assertStringNotContainsString('hidden-guide', $content);
        $this->get('/blog/sitemap.xml')->assertNotFound();
    }

    public static function platformProvider(): array
    {
        return [
            'chatgpt' => ['chatgpt', 'ChatGPT folders, right in your sidebar'],
            'claude' => ['claude', 'Folders for Claude, inside the sidebar you already use'],
            'gemini' => ['gemini', 'Gemini folders for every chat you want to keep'],
        ];
    }

    #[DataProvider('platformProvider')]
    public function test_platform_landing_page_has_canonical_url_and_heading(string $platform, string $h1): void
    {
        $response = $this->get("/{$platform}-folders");

        $response->assertOk();
        $response->assertSee('<link rel="canonical" href="'.self::BASE_URL."/{$platform}-folders\">", false);
        $response->assertSee($h1);
        $response->assertSee('"@type":"FAQPage"', false);
        $response->assertSee('"@type":"SoftwareApplication"', false);
    }

    public function test_unknown_platform_returns_404(): void
    {
        $this->get('/grok-folders')->assertNotFound();
    }

    public function test_home_page_has_canonical_social_tags_and_no_rating_markup(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('<link rel="canonical" href="'.self::BASE_URL.'/">', false);
        $response->assertSee('<meta name="robots" content="index,follow">', false);
        $response->assertSee('<meta property="og:image" content="'.self::BASE_URL.'/images/og/ai-folders-og.jpg">', false);
        $response->assertSee('"@type":"SoftwareApplication"', false);
        $response->assertDontSee('aggregateRating', false);
    }

    public function test_faq_page_marks_up_every_question(): void
    {
        $response = $this->get('/faq');

        $response->assertOk();
        preg_match('#<script type="application/ld\+json">(\{"@context":"https://schema.org","@type":"FAQPage".*?)</script>#', $response->getContent(), $matches);
        $this->assertNotEmpty($matches, 'FAQPage structured data is missing.');

        $data = json_decode($matches[1], true);
        $this->assertCount(count(config('faq')), $data['mainEntity']);
    }

    public function test_checkout_success_is_not_indexed(): void
    {
        $this->get('/checkout/success')
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex,nofollow">', false);
    }
}
