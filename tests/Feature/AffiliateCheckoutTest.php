<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use SoftTools\Affiliates\Models\Affiliate;
use Tests\TestCase;

class AffiliateCheckoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'payments.polar.access_token' => 'polar_test_token',
            'payments.polar.server' => 'sandbox',
            'payments.polar.product_lifetime' => 'prod_lifetime',
        ]);

        Http::fake([
            'sandbox-api.polar.sh/v1/checkouts/*' => Http::response(['id' => 'chk_new', 'url' => 'https://sandbox.polar.sh/checkout/chk_new'], 201),
            '*' => Http::response([], 404),
        ]);
    }

    public function test_referral_cookie_is_sent_as_checkout_metadata(): void
    {
        Affiliate::factory()->create(['code' => 'john']);

        $this->withCookie('affiliate_ref', 'john')
            ->get('/polar/checkout/lifetime')
            ->assertRedirect('https://sandbox.polar.sh/checkout/chk_new');

        $this->assertSame(['affiliate' => 'john'], $this->checkoutBody()['metadata'] ?? null);
    }

    public function test_checkout_without_referral_has_no_metadata(): void
    {
        $this->get('/polar/checkout/lifetime')->assertRedirect();

        $this->assertArrayNotHasKey('metadata', $this->checkoutBody());
    }

    public function test_suspended_affiliate_is_not_sent(): void
    {
        Affiliate::factory()->suspended()->create(['code' => 'gone']);

        $this->withCookie('affiliate_ref', 'gone')->get('/polar/checkout/lifetime')->assertRedirect();

        $this->assertArrayNotHasKey('metadata', $this->checkoutBody());
    }

    /**
     * @return array<string, mixed>
     */
    private function checkoutBody(): array
    {
        $request = Http::recorded(fn (Request $request) => str_contains($request->url(), '/v1/checkouts/'))
            ->map(fn (array $pair) => $pair[0])
            ->first();

        $this->assertNotNull($request, 'No Polar checkout request was sent.');

        return $request->data();
    }
}
