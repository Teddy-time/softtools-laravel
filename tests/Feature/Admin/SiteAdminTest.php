<?php

namespace Tests\Feature\Admin;

use App\Filament\Resources\Sites\Pages\CreateSite;
use App\Filament\Resources\Sites\Pages\EditSite;
use App\Filament\Resources\Sites\Pages\ListSites;
use App\Filament\Resources\Sites\Schemas\SiteSettings;
use App\Models\Site;
use App\Models\User;
use App\Tenancy\Sites;
use Filament\Actions\DeleteAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\Repeater;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SiteAdminTest extends TestCase
{
    use RefreshDatabase;

    private const SECRET = 'whsec_brand-b-secret-value';

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->admin()->withMfa()->create());
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        app(Sites::class)->default();
    }

    public function test_sites_are_listed(): void
    {
        $this->get('/admin/sites')->assertOk()->assertSee('Default site')->assertSee('Multi-site mode is off');
    }

    public function test_a_brand_can_be_added_with_its_own_settings(): void
    {
        $undoRepeaterFake = Repeater::fake();

        Livewire::test(CreateSite::class)
            ->fillForm([
                'id' => 'brandb',
                'name' => 'Brand B',
                'domains' => [['domain' => 'BrandB.test'], ['domain' => 'www.brandb.test']],
                'settings' => [
                    'app' => ['name' => 'Brand B', 'url' => 'https://brandb.test'],
                    'blog' => ['enabled' => '0'],
                    'payments' => [
                        'plan_prices' => ['monthly' => '9.99'],
                        'polar' => ['webhook_secret' => self::SECRET, 'product_monthly' => 'prod_b_monthly'],
                    ],
                ],
            ])
            ->set('data.other_settings', ['analytics.enabled' => 'false', 'seo.offers' => '[]'])
            ->call('create')
            ->assertHasNoFormErrors();

        $undoRepeaterFake();

        $site = Site::query()->findOrFail('brandb');

        $this->assertSame('Brand B', $site->name);
        $this->assertSame(['brandb.test', 'www.brandb.test'], $site->domains()->orderBy('domain')->pluck('domain')->all());
        $this->assertSame([
            'app.name' => 'Brand B',
            'app.url' => 'https://brandb.test',
            'payments.polar.product_monthly' => 'prod_b_monthly',
            'blog.enabled' => false,
            'payments.plan_prices.monthly' => 9.99,
            'payments.polar.webhook_secret' => self::SECRET,
            'analytics.enabled' => false,
            'seo.offers' => [],
        ], $site->configOverrides());
    }

    public function test_a_new_brand_needs_a_name_url_and_valid_domains(): void
    {
        $undoRepeaterFake = Repeater::fake();

        Livewire::test(CreateSite::class)
            ->fillForm([
                'id' => 'Brand B',
                'name' => 'Brand B',
                'domains' => [['domain' => 'https://brandb.test/']],
            ])
            ->call('create')
            ->assertHasFormErrors(['id', 'domains.0.domain', 'settings.app.name', 'settings.app.url']);

        $undoRepeaterFake();

        $this->assertNull(Site::query()->find('brandb'));
    }

    public function test_secrets_are_kept_out_of_the_page_and_kept_when_left_blank(): void
    {
        $site = $this->brandB();

        Livewire::test(EditSite::class, ['record' => 'brandb'])
            ->assertDontSee(self::SECRET)
            ->assertSchemaStateSet(['settings.app.name' => 'Brand B', 'other_settings' => ['analytics.enabled' => 'false']])
            ->fillForm(['settings.payments.plan_prices.monthly' => '12'])
            ->call('save')
            ->assertHasNoFormErrors();

        $config = $site->fresh()->configOverrides();
        $this->assertSame(self::SECRET, $config['payments.polar.webhook_secret']);
        $this->assertSame(12, $config['payments.plan_prices.monthly']);
        $this->assertFalse($config['analytics.enabled']);

        Livewire::test(EditSite::class, ['record' => 'brandb'])
            ->fillForm(['clear_secrets' => ['payments.polar.webhook_secret'], 'settings.payments.plan_prices.monthly' => null])
            ->call('save')
            ->assertHasNoFormErrors();

        $config = $site->fresh()->configOverrides();
        $this->assertArrayNotHasKey('payments.polar.webhook_secret', $config);
        $this->assertArrayNotHasKey('payments.plan_prices.monthly', $config);
        $this->assertSame('Brand B', $config['app.name']);
    }

    public function test_the_default_site_can_be_edited_with_env_fallbacks_but_not_deleted(): void
    {
        Livewire::test(EditSite::class, ['record' => 'default'])
            ->assertActionHidden(DeleteAction::class)
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame([], Site::query()->findOrFail('default')->configOverrides());

        Livewire::test(ListSites::class)
            ->assertTableActionHidden(DeleteAction::class, 'default')
            ->assertTableActionVisible(DeleteAction::class, $this->brandB());
    }

    public function test_search_engine_and_navigation_settings_are_saved_per_site(): void
    {
        $site = $this->brandB();
        $undoRepeaterFake = Repeater::fake();

        Livewire::test(EditSite::class, ['record' => 'brandb'])
            ->fillForm([
                'settings.seo.indexable' => '0',
                'settings.seo.logo' => '/images/brandb-logo.png',
                'settings.seo.google_site_verification' => 'google-code-b',
                'settings.seo.pages' => [
                    ['route' => 'pricing', 'title' => 'Brand B pricing', 'description' => '', 'image' => ''],
                ],
                'settings.navigation.header' => [
                    ['label' => 'Docs', 'route' => null, 'url' => 'https://docs.brandb.test'],
                    ['label' => 'Plans', 'route' => 'pricing'],
                ],
                'settings.navigation.cta.mode' => 'hidden',
                'settings.navigation.tagline' => 'Brand B tagline',
                'settings.navigation.footer' => [
                    ['title' => 'Apps', 'type' => 'platforms'],
                    ['title' => 'Company', 'type' => 'links', 'links' => [['label' => 'Contact', 'route' => 'contact']]],
                ],
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $config = $site->fresh()->configOverrides();

        $this->assertFalse($config['seo.indexable']);
        $this->assertSame('/images/brandb-logo.png', $config['seo.logo']);
        $this->assertSame('google-code-b', $config['seo.google_site_verification']);
        $this->assertSame(['pricing' => ['title' => 'Brand B pricing']], $config['seo.pages']);
        $this->assertSame([
            ['label' => 'Docs', 'url' => 'https://docs.brandb.test'],
            ['label' => 'Plans', 'route' => 'pricing'],
        ], $config['navigation.header']);
        $this->assertFalse($config['navigation.cta']);
        $this->assertSame('Brand B tagline', $config['navigation.tagline']);
        $this->assertSame([
            ['title' => 'Apps', 'source' => 'platforms'],
            ['title' => 'Company', 'links' => [['label' => 'Contact', 'route' => 'contact']]],
        ], $config['navigation.footer']);
        $this->assertArrayNotHasKey('navigation.header', SiteSettings::formState($site->fresh())['other_settings']);

        Livewire::test(EditSite::class, ['record' => 'brandb'])
            ->assertSchemaStateSet([
                'settings.seo.indexable' => '0',
                'settings.navigation.cta.mode' => 'hidden',
                'settings.navigation.tagline' => 'Brand B tagline',
            ]);

        $undoRepeaterFake();
    }

    public function test_menu_links_must_be_paths_or_web_urls(): void
    {
        $this->brandB();
        $undoRepeaterFake = Repeater::fake();

        Livewire::test(EditSite::class, ['record' => 'brandb'])
            ->fillForm([
                'settings.navigation.header' => [['label' => 'Bad', 'route' => null, 'url' => 'javascript:alert(1)']],
            ])
            ->call('save')
            ->assertHasFormErrors(['settings.navigation.header.0.url']);

        $undoRepeaterFake();

        $this->assertArrayNotHasKey('navigation.header', Site::query()->findOrFail('brandb')->configOverrides());
    }

    private function brandB(): Site
    {
        $site = new Site(['id' => 'brandb', 'name' => 'Brand B']);
        $site->config = [
            'app.name' => 'Brand B',
            'app.url' => 'https://brandb.test',
            'payments.polar.webhook_secret' => self::SECRET,
            'analytics.enabled' => false,
        ];
        $site->save();
        $site->createDomain('brandb.test');

        return $site;
    }
}
