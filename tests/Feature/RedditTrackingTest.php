<?php

namespace Tests\Feature;

use App\Analytics\Providers\Reddit\RedditTracker;
use App\Analytics\Support\Hasher;
use App\Jobs\SendConversionEvent;
use App\Models\ConversionAttribution;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Http;
use Illuminate\Testing\TestResponse;
use StandardWebhooks\Webhook;
use Tests\TestCase;

class RedditTrackingTest extends TestCase
{
    use RefreshDatabase;

    private const PIXEL_ID = 't2_testpixel';

    private const CAPI_TOKEN = 'reddit-capi-token';

    private const ENDPOINT = 'https://ads-api.reddit.com/api/v3/pixels/'.self::PIXEL_ID.'/conversion_events';

    private string $webhookSecret;

    protected function setUp(): void
    {
        parent::setUp();

        $this->webhookSecret = 'whsec_'.base64_encode(random_bytes(24));

        config([
            'analytics.enabled' => true,
            'analytics.queue' => null,
            'analytics.consent.required' => false,
            'analytics.platforms.reddit.enabled' => true,
            'analytics.platforms.reddit.client_side' => true,
            'analytics.platforms.reddit.server_side' => true,
            'analytics.platforms.reddit.pixel_id' => self::PIXEL_ID,
            'analytics.platforms.reddit.capi_token' => self::CAPI_TOKEN,
            'analytics.platforms.reddit.test_id' => null,
            'analytics.platforms.reddit.endpoint' => 'https://ads-api.reddit.com/api/v3/pixels/{pixel_id}/conversion_events',
            'payments.polar.access_token' => 'polar_test_token',
            'payments.polar.webhook_secret' => $this->webhookSecret,
            'payments.polar.server' => 'sandbox',
            'payments.polar.product_monthly' => 'prod_monthly',
            'payments.polar.product_yearly' => 'prod_yearly',
            'payments.polar.product_lifetime' => 'prod_lifetime',
        ]);

        Http::fake([
            'ads-api.reddit.com/*' => Http::response(['ok' => true], 200),
            'sandbox-api.polar.sh/v1/checkouts/*' => Http::response(['id' => 'chk_new', 'url' => 'https://sandbox.polar.sh/checkout/chk_new'], 201),
            '*' => Http::response([], 404),
        ]);
    }

    public function test_pixel_is_omitted_when_disabled(): void
    {
        config(['analytics.platforms.reddit.enabled' => false]);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('redditstatic.com/ads/pixel.js', false)
            ->assertDontSee('window.SoftTrack', false);
    }

    public function test_pixel_is_rendered_when_enabled(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('redditstatic.com/ads/pixel.js', false)
            ->assertSee('var pixelId = "'.self::PIXEL_ID.'"', false)
            ->assertSee('pixel.js?pixel_id=', false)
            ->assertSee("rdt('init', pixelId", false)
            ->assertSee("SoftTrack.register('reddit'", false);
    }

    public function test_pixel_is_omitted_when_client_side_is_off(): void
    {
        config(['analytics.platforms.reddit.client_side' => false]);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('redditstatic.com/ads/pixel.js', false);
    }

    public function test_click_id_is_persisted_to_cookie(): void
    {
        $this->get('/?rdt_cid=click_abc')
            ->assertOk()
            ->assertCookie('st_click_ids', json_encode(['reddit' => 'click_abc']));
    }

    public function test_checkout_start_records_attribution(): void
    {
        $this->withCookie('st_click_ids', json_encode(['reddit' => 'click_abc']))
            ->withUnencryptedCookie('_rdt_uuid', 'uuid_abc')
            ->withHeader('User-Agent', 'TestBrowser/1.0')
            ->get('/polar/checkout/lifetime')
            ->assertRedirect('https://sandbox.polar.sh/checkout/chk_new');

        $attribution = ConversionAttribution::query()->where('checkout_id', 'chk_new')->firstOrFail();

        $this->assertSame('polar', $attribution->provider);
        $this->assertSame('TestBrowser/1.0', $attribution->user_agent);
        $this->assertSame(['reddit' => 'click_abc'], $attribution->click_ids);
        $this->assertSame(['reddit' => ['uuid' => 'uuid_abc']], $attribution->cookies);
        $this->assertNotNull($attribution->ip);
    }

    public function test_order_paid_sends_one_deduplicated_capi_event(): void
    {
        ConversionAttribution::query()->create([
            'provider' => 'polar',
            'checkout_id' => 'chk_1',
            'ip' => '203.0.113.5',
            'user_agent' => 'TestBrowser/1.0',
            'click_ids' => ['reddit' => 'click_abc'],
            'cookies' => ['reddit' => ['uuid' => 'uuid_abc']],
            'consent' => true,
        ]);

        $this->postPolarWebhook($this->orderPaid('chk_1', 'purchase'))->assertStatus(202);

        $requests = $this->redditRequests();
        $this->assertCount(1, $requests);

        /** @var Request $request */
        $request = $requests[0];
        $this->assertArrayNotHasKey('test_id', $request->data()['data']);
        $event = $request->data()['data']['events'][0];

        $this->assertSame(self::ENDPOINT, $request->url());
        $this->assertTrue($request->hasHeader('Authorization', 'Bearer '.self::CAPI_TOKEN));
        $this->assertSame(strtotime('2026-10-05T10:00:00Z') * 1000, $event['event_at']);
        $this->assertSame('WEBSITE', $event['action_source']);
        $this->assertSame('PURCHASE', $event['type']['tracking_type']);
        $this->assertSame('chk_1', $event['metadata']['conversion_id']);
        $this->assertEquals(79.0, $event['metadata']['value']);
        $this->assertSame('USD', $event['metadata']['currency']);
        $this->assertSame('click_abc', $event['click_id']);
        $this->assertSame(hash('sha256', 'buyer@example.com'), $event['user']['email']);
        $this->assertSame('203.0.113.5', $event['user']['ip_address']);
        $this->assertSame('TestBrowser/1.0', $event['user']['user_agent']);
        $this->assertSame('uuid_abc', $event['user']['uuid']);

        $this->assertNotNull(ConversionAttribution::query()->where('checkout_id', 'chk_1')->value('server_tracked_at'));
    }

    public function test_test_id_is_sent_when_configured(): void
    {
        config(['analytics.platforms.reddit.test_id' => 't2_test_123']);

        $this->postPolarWebhook($this->orderPaid('chk_test', 'purchase'))->assertStatus(202);

        $this->assertSame('t2_test_123', $this->redditRequests()[0]->data()['data']['test_id']);
    }

    public function test_email_is_canonicalized_reddit_style(): void
    {
        $this->assertSame('alice@example.com', RedditTracker::canonicalEmail('Al.ice+Apple@Example.Com'));
        $this->assertSame(
            'ff8d9819fc0e12bf0d24892e45987e249a28dce836a85cad60e28eaaa8c6d976',
            Hasher::hash(RedditTracker::canonicalEmail('Al.ice+Apple@Example.Com')),
        );
    }

    public function test_webhook_retry_does_not_send_twice(): void
    {
        // The test app is reused across requests, so after-response callbacks
        // would replay; count dispatched jobs instead of HTTP calls.
        Bus::fake([SendConversionEvent::class]);

        $payload = $this->orderPaid('chk_2', 'purchase');

        $this->postPolarWebhook($payload)->assertStatus(202);
        $this->postPolarWebhook($payload)->assertStatus(202);

        Bus::assertDispatchedTimes(SendConversionEvent::class, 1);
    }

    public function test_subscription_create_is_tracked(): void
    {
        $this->postPolarWebhook($this->orderPaid('chk_sub', 'subscription_create', 'prod_yearly', 4900))
            ->assertStatus(202);

        $requests = $this->redditRequests();
        $this->assertCount(1, $requests);
        $this->assertSame('chk_sub', $requests[0]->data()['data']['events'][0]['metadata']['conversion_id']);
    }

    public function test_subscription_renewal_is_not_tracked(): void
    {
        $this->postPolarWebhook($this->orderPaid('chk_cycle', 'subscription_cycle', 'prod_monthly', 699))
            ->assertStatus(202);

        $this->assertCount(0, $this->redditRequests());
    }

    public function test_fulfillment_is_unchanged_when_tracking_is_disabled(): void
    {
        config(['analytics.platforms.reddit.enabled' => false]);

        $this->postPolarWebhook($this->orderPaid('chk_off', 'purchase'))->assertStatus(202);
        $this->postPolarWebhook($this->orderPaid('chk_off_sub', 'subscription_create', 'prod_yearly', 4900))
            ->assertStatus(202);

        $this->assertDatabaseHas('licenses', [
            'provider' => 'polar',
            'provider_transaction_id' => 'chk_off',
            'plan' => 'lifetime',
        ]);
        $this->assertDatabaseCount('conversion_attributions', 0);
        $this->assertCount(0, $this->redditRequests());
    }

    public function test_nothing_is_sent_when_server_side_is_off(): void
    {
        config(['analytics.platforms.reddit.server_side' => false]);

        $this->postPolarWebhook($this->orderPaid('chk_3', 'purchase'))->assertStatus(202);

        $this->assertCount(0, $this->redditRequests());
    }

    public function test_success_page_fires_client_purchase_with_checkout_id(): void
    {
        $this->get('/checkout/success?provider=polar&checkout_id=chk_success')
            ->assertOk()
            ->assertSee("window.SoftTrack?.track('purchase'", false)
            ->assertSee('eventId: "chk_success"', false);
    }

    public function test_track_directive_renders_soft_track_call(): void
    {
        $html = Blade::render("@track('lead', ['eventId' => 'lead_1'])");

        $this->assertStringContainsString("window.SoftTrack.track('lead'", $html);
        $this->assertStringContainsString('lead_1', $html);
    }

    /**
     * @return array<string, mixed>
     */
    private function orderPaid(string $checkoutId, string $billingReason, string $productId = 'prod_lifetime', int $netAmount = 7900): array
    {
        return [
            'type' => 'order.paid',
            'data' => [
                'id' => 'ord_'.$checkoutId,
                'checkout_id' => $checkoutId,
                'billing_reason' => $billingReason,
                'subscription_id' => str_starts_with($billingReason, 'subscription') ? 'sub_'.$checkoutId : null,
                'customer' => ['email' => 'Bu.yer+ads@Example.com', 'name' => 'Buyer'],
                'product_id' => $productId,
                'net_amount' => $netAmount,
                'currency' => 'usd',
                'created_at' => '2026-10-05T10:00:00Z',
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function postPolarWebhook(array $payload): TestResponse
    {
        $body = json_encode($payload);
        $id = 'msg_'.bin2hex(random_bytes(6));
        $timestamp = time();
        $signature = (new Webhook($this->webhookSecret))->sign($id, $timestamp, $body);

        return $this->call('POST', '/polar/webhook', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_WEBHOOK_ID' => $id,
            'HTTP_WEBHOOK_TIMESTAMP' => (string) $timestamp,
            'HTTP_WEBHOOK_SIGNATURE' => $signature,
        ], $body);
    }

    /**
     * @return list<Request>
     */
    private function redditRequests(): array
    {
        return Http::recorded(fn (Request $request) => str_contains($request->url(), 'ads-api.reddit.com'))
            ->map(fn (array $pair) => $pair[0])
            ->values()
            ->all();
    }
}
