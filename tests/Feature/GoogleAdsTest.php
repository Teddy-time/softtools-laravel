<?php

namespace Tests\Feature;

use App\Models\License;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GoogleAdsTest extends TestCase
{
    use RefreshDatabase;

    private const ADS_ID = 'AW-1234567890';

    private const PURCHASE_LABEL = '3n-yCN7zrIodELStpOED';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.google_ads.id' => self::ADS_ID,
            'services.google_ads.purchase_label' => self::PURCHASE_LABEL,
        ]);

        Http::fake(['*' => Http::response([], 404)]);
    }

    public function test_tag_is_omitted_when_not_configured(): void
    {
        config(['services.google_ads.id' => null]);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('googletagmanager.com/gtag/js', false);
    }

    public function test_tag_is_rendered_on_every_page_when_configured(): void
    {
        foreach (['/', '/pricing', '/faq'] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSee('https://www.googletagmanager.com/gtag/js?id='.self::ADS_ID, false)
                ->assertSee("gtag('config', \"".self::ADS_ID.'")', false);
        }
    }

    public function test_conversion_is_not_sent_without_transaction_id(): void
    {
        $this->get('/checkout/success')
            ->assertOk()
            ->assertDontSee("gtag('event', 'conversion'", false);
    }

    public function test_conversion_waits_for_license_poll_when_license_is_pending(): void
    {
        $response = $this->get('/checkout/success?provider=polar&checkout_id=chk_pending');

        $response->assertOk()
            ->assertSee("gtag('event', 'conversion'", false)
            ->assertSee('"'.self::ADS_ID.'\/'.self::PURCHASE_LABEL.'"', false)
            ->assertSee("'transaction_id': \"chk_pending\"", false)
            ->assertSee('window.trackPurchase?.(data.license.plan)', false)
            ->assertDontSee('window.trackPurchase(', false);
    }

    public function test_conversion_fires_on_load_with_plan_when_license_is_ready(): void
    {
        $user = User::factory()->create();
        License::query()->create([
            'user_id' => $user->id,
            'key' => 'AIF-TEST-TEST-TEST',
            'status' => License::STATUS_ACTIVE,
            'plan' => License::PLAN_YEARLY,
            'provider' => 'polar',
            'provider_transaction_id' => 'chk_ready',
        ]);

        $this->get('/checkout/success?provider=polar&checkout_id=chk_ready')
            ->assertOk()
            ->assertSee("'transaction_id': \"chk_ready\"", false)
            ->assertSee('window.trackPurchase("yearly")', false);
    }
}
