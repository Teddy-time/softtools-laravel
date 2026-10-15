<?php

namespace Tests\Feature;

use App\Models\License;
use App\Models\Site;
use App\Models\User;
use App\Tenancy\Sites;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Testing\TestResponse;
use SoftTools\Affiliates\Enums\CommissionModel;
use SoftTools\Affiliates\Models\Affiliate;
use SoftTools\Affiliates\Models\AffiliateCommission;
use SoftTools\Blog\Models\Post;
use StandardWebhooks\Webhook;
use Tests\TestCase;

class MultiSiteTest extends TestCase
{
    use RefreshDatabase;

    private const BRAND_B_WEBHOOK_SECRET = 'whsec_YnJhbmRiLXdlYmhvb2stc2VjcmV0LTEyMzQ1Ng==';

    protected function setUp(): void
    {
        parent::setUp();

        config(['sites.enabled' => true, 'analytics.enabled' => false, 'app.url' => 'http://default.test']);
        Http::fake(['*' => Http::response([], 404)]);

        app(Sites::class)->default()->createDomain('default.test');

        $this->artisan('site:create', ['id' => 'brandb', 'domain' => 'brandb.test', '--name' => 'Brand B'])
            ->assertSuccessful();

        $brandB = Site::query()->findOrFail('brandb');
        $brandB->setConfigValue('app.url', 'http://brandb.test');
        $brandB->setConfigValue('payments.plan_prices.monthly', 9.99);
        $brandB->setConfigValue('payments.polar.webhook_secret', self::BRAND_B_WEBHOOK_SECRET);
        $brandB->setConfigValue('payments.polar.product_lifetime', 'prod_brandb_lifetime');
        $brandB->save();
    }

    public function test_each_domain_is_served_as_its_own_brand(): void
    {
        $this->get('http://default.test/pricing')
            ->assertOk()
            ->assertSee('$6.99')
            ->assertDontSee('$9.99');

        $this->get('http://brandb.test/pricing')
            ->assertOk()
            ->assertSee('$9.99')
            ->assertDontSee('$6.99')
            ->assertSee('"price":"9.99"', false)
            ->assertSee('http://brandb.test/pricing', false);
    }

    public function test_unknown_domains_are_not_served(): void
    {
        $this->get('http://unknown.test/')->assertNotFound();
    }

    public function test_single_site_mode_serves_every_domain_as_the_default_site(): void
    {
        config(['sites.enabled' => false]);

        $this->get('http://unknown.test/pricing')->assertOk()->assertSee('$6.99');
        $this->get('http://brandb.test/pricing')->assertOk()->assertSee('$6.99');
    }

    public function test_features_can_be_switched_off_for_one_brand(): void
    {
        $this->artisan('site:config', ['site' => 'brandb', 'key' => 'blog.enabled', 'value' => 'false'])->assertSuccessful();
        $this->artisan('site:config', ['site' => 'brandb', 'key' => 'affiliates.enabled', 'value' => 'false'])->assertSuccessful();

        $this->get('http://brandb.test/blog')->assertNotFound();
        $this->get('http://brandb.test/affiliate-program')->assertNotFound();
        $this->get('http://brandb.test/faq')->assertOk()->assertDontSee('>Blog</a>', false);

        $this->get('http://default.test/blog')->assertOk();
        $this->get('http://default.test/affiliate-program')->assertOk();
    }

    public function test_blog_posts_belong_to_their_brand(): void
    {
        Post::factory()->create(['title' => 'Default brand news', 'slug' => 'news']);
        app(Sites::class)->runAs('brandb', fn () => Post::factory()->create(['title' => 'Brand B news', 'slug' => 'news']));

        $this->get('http://default.test/blog/news')->assertOk()->assertSee('Default brand news')->assertDontSee('Brand B news');
        $this->get('http://brandb.test/blog/news')->assertOk()->assertSee('Brand B news')->assertDontSee('Default brand news');
        $this->get('http://brandb.test/blog')->assertOk()->assertDontSee('Default brand news');
    }

    public function test_licenses_only_work_on_the_brand_that_sold_them(): void
    {
        $user = User::factory()->create();

        $license = app(Sites::class)->runAs('brandb', fn () => License::query()->create([
            'user_id' => $user->id,
            'key' => 'BRANDB-KEY-0001',
            'status' => License::STATUS_ACTIVE,
            'plan' => License::PLAN_LIFETIME,
            'max_activations' => 3,
            'provider' => 'polar',
        ]));

        $this->assertSame('brandb', $license->site_id);

        $this->postJson('http://brandb.test/api/v1/license/status', ['key' => 'BRANDB-KEY-0001'])->assertOk();
        $this->postJson('http://default.test/api/v1/license/status', ['key' => 'BRANDB-KEY-0001'])->assertStatus(422);
    }

    public function test_a_sale_on_a_brand_uses_its_payment_settings_and_credits_the_shared_program(): void
    {
        Affiliate::factory()->deal(CommissionModel::RecurringMonths, 2500, 12)->create(['code' => 'john']);

        $this->postPolarWebhook('http://brandb.test/polar/webhook', [
            'type' => 'order.paid',
            'data' => [
                'id' => 'ord_b1',
                'checkout_id' => 'chk_b1',
                'billing_reason' => 'purchase',
                'subscription_id' => null,
                'customer_id' => 'cus_1',
                'customer' => ['id' => 'cus_1', 'email' => 'buyer@example.com', 'name' => 'Buyer'],
                'product_id' => 'prod_brandb_lifetime',
                'net_amount' => 7900,
                'currency' => 'usd',
                'metadata' => ['affiliate' => 'john'],
                'created_at' => '2026-10-05T10:00:00Z',
            ],
        ])->assertStatus(202);

        $license = License::query()->withoutGlobalScope('site')->where('provider_transaction_id', 'chk_b1')->firstOrFail();
        $this->assertSame('brandb', $license->site_id);
        $this->assertSame(License::PLAN_LIFETIME, $license->plan);

        $commission = AffiliateCommission::query()->where('order_id', 'ord_b1')->firstOrFail();
        $this->assertSame('brandb', $commission->site_id);
        $this->assertSame('brandb', $commission->referral->site_id);
    }

    public function test_site_settings_are_kept_encrypted_and_listed_masked(): void
    {
        $raw = (string) Site::query()->toBase()->where('id', 'brandb')->value('config');
        $this->assertStringNotContainsString(self::BRAND_B_WEBHOOK_SECRET, $raw);

        $this->artisan('site:config', ['site' => 'brandb'])
            ->expectsOutputToContain('payments.plan_prices.monthly')
            ->doesntExpectOutputToContain(self::BRAND_B_WEBHOOK_SECRET)
            ->assertSuccessful();

        $this->artisan('site:list')->expectsOutputToContain('brandb.test')->assertSuccessful();
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function postPolarWebhook(string $url, array $payload): TestResponse
    {
        $body = (string) json_encode($payload);
        $id = 'msg_'.bin2hex(random_bytes(6));
        $timestamp = time();
        $signature = (new Webhook(self::BRAND_B_WEBHOOK_SECRET))->sign($id, $timestamp, $body);

        return $this->call('POST', $url, [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_WEBHOOK_ID' => $id,
            'HTTP_WEBHOOK_TIMESTAMP' => (string) $timestamp,
            'HTTP_WEBHOOK_SIGNATURE' => $signature,
        ], $body);
    }
}
