<?php

namespace Tests\Feature;

use App\Models\Site;
use App\Support\Navigation;
use App\Tenancy\Sites;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class NavigationTest extends TestCase
{
    use RefreshDatabase;

    private const THEME = 'navtesttheme';

    protected function tearDown(): void
    {
        File::deleteDirectory(resource_path('views/sites/'.self::THEME));

        parent::tearDown();
    }

    public function test_the_default_menus_render_in_the_header_and_footer(): void
    {
        $response = $this->get('/faq')->assertOk();

        foreach (['Home', 'Features', 'Pricing', 'Reviews', 'FAQ', 'Blog', 'Contact'] as $label) {
            $response->assertSee('>'.$label.'</a>', false);
        }

        $response
            ->assertSee('download="AI-Folders-Manual.pdf"', false)
            ->assertSee('Get The Manual')
            ->assertSee('Organize ChatGPT, Gemini, and Claude conversations into folders')
            ->assertSeeInOrder(['>Product</h4>', '>Platforms</h4>', '>Legal</h4>'], false)
            ->assertSee('href="'.route('platform', 'chatgpt').'"', false)
            ->assertSee('>ChatGPT Folders</a>', false)
            ->assertSee('>Affiliates</a>', false)
            ->assertSee('© SoftTools. All rights reserved.', false);
    }

    public function test_a_site_can_replace_its_header_links(): void
    {
        config(['navigation.header' => [
            ['label' => 'Docs', 'url' => 'https://docs.example.com'],
            ['label' => 'Pricing', 'route' => 'pricing'],
        ]]);

        $header = app(Navigation::class)->header();

        $this->assertSame(['Docs', 'Pricing'], array_column($header, 'label'));
        $this->assertTrue($header[0]['external']);
        $this->assertSame(route('pricing'), $header[1]['url']);
        $this->assertFalse($header[1]['external']);

        $this->get('/faq')
            ->assertOk()
            ->assertSee('href="https://docs.example.com" target="_blank" rel="noopener">Docs</a>', false);
    }

    public function test_links_to_missing_pages_switched_off_features_and_unsafe_urls_are_dropped(): void
    {
        config([
            'blog.enabled' => false,
            'affiliates.enabled' => false,
            'navigation.header' => [
                ['label' => 'Nowhere', 'route' => 'no-such-route'],
                ['label' => 'Blog', 'route' => 'blog.index'],
                ['label' => 'Affiliates', 'route' => 'affiliate-program'],
                ['label' => 'Bad', 'url' => 'javascript:alert(1)'],
                ['label' => '', 'route' => 'faq'],
                ['label' => 'FAQ', 'route' => 'faq'],
            ],
        ]);

        $this->assertSame(['FAQ'], array_column(app(Navigation::class)->header(), 'label'));
    }

    public function test_the_header_button_and_tagline_can_be_changed_or_hidden(): void
    {
        config([
            'navigation.cta' => ['label' => 'Start free', 'url' => 'https://app.example.com/signup'],
            'navigation.tagline' => 'Our own tagline.',
        ]);

        $this->get('/faq')
            ->assertOk()
            ->assertSee('Start free')
            ->assertSee('Our own tagline.')
            ->assertDontSee('Get The Manual');

        config(['navigation.cta' => false, 'navigation.tagline' => '']);

        $this->assertNull(app(Navigation::class)->cta());
        $this->get('/faq')->assertOk()->assertDontSee('Start free')->assertDontSee('Our own tagline.');
    }

    public function test_footer_columns_without_links_are_left_out(): void
    {
        config(['platforms' => []]);

        $titles = array_column(app(Navigation::class)->footerColumns(), 'title');

        $this->assertSame(['Product', 'Legal'], $titles);
    }

    public function test_each_site_gets_its_own_brand_links_and_theme(): void
    {
        config(['sites.enabled' => true, 'analytics.enabled' => false, 'app.url' => 'http://default.test']);
        app(Sites::class)->default()->createDomain('default.test');

        $brandB = new Site(['id' => 'brandb', 'name' => 'Brand B']);
        $brandB->config = [
            'app.url' => 'http://brandb.test',
            'seo.site_name' => 'Brand B',
            'seo.logo' => '/images/brandb-logo.png',
            'seo.publisher' => 'Brand B Ltd',
            'navigation.header' => [['label' => 'Plans', 'route' => 'pricing']],
        ];
        $brandB->save();
        $brandB->createDomain('brandb.test');

        $brandBPage = $this->get('http://brandb.test/faq')
            ->assertOk()
            ->assertSee('<img src="/images/brandb-logo.png" class="h-9 flex" alt="Brand B"', false)
            ->assertSee('://brandb.test/pricing">Plans</a>', false)
            ->assertSee('© Brand B Ltd. All rights reserved.', false);

        // Only the footer's default Product column still links to Reviews.
        $this->assertSame(1, substr_count($brandBPage->getContent(), '://brandb.test/reviews"'));

        $this->get('http://default.test/faq')
            ->assertOk()
            ->assertSee('alt="Softtools AI Folders"', false)
            ->assertSee('://default.test/reviews">Reviews</a>', false);

        File::ensureDirectoryExists(resource_path('views/sites/'.self::THEME.'/partials'));
        File::put(resource_path('views/sites/'.self::THEME.'/partials/footer.blade.php'), '<footer>Brand B theme footer</footer>');
        $brandB->update(['theme' => self::THEME]);

        $this->get('http://brandb.test/faq')
            ->assertOk()
            ->assertSee('Brand B theme footer')
            ->assertSee('://brandb.test/pricing">Plans</a>', false);

        $this->get('http://default.test/faq')->assertOk()->assertDontSee('Brand B theme footer');
    }

    public function test_requests_on_a_sites_other_domain_are_sent_to_its_main_domain(): void
    {
        config(['sites.enabled' => true, 'analytics.enabled' => false, 'app.url' => 'http://default.test']);
        app(Sites::class)->default()->createDomain('default.test');

        $brandB = new Site(['id' => 'brandb', 'name' => 'Brand B']);
        $brandB->config = ['app.url' => 'https://www.brandb.test'];
        $brandB->save();
        $brandB->createDomain('brandb.test');
        $brandB->createDomain('www.brandb.test');

        $this->get('http://brandb.test/pricing?ref=x')
            ->assertStatus(301)
            ->assertHeader('Location', 'https://www.brandb.test/pricing?ref=x');

        $this->assertNotSame(301, $this->post('http://brandb.test/polar/webhook')->status());

        config(['seo.redirect_to_canonical_host' => false]);
        $this->get('http://brandb.test/pricing')->assertOk();
    }
}
