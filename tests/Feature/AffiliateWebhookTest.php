<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Testing\TestResponse;
use Mockery;
use SoftTools\Affiliates\CommissionEngine;
use SoftTools\Affiliates\Enums\CommissionModel;
use SoftTools\Affiliates\Enums\CommissionStatus;
use SoftTools\Affiliates\Models\Affiliate;
use SoftTools\Affiliates\Models\AffiliateCommission;
use StandardWebhooks\Webhook;
use Tests\TestCase;

class AffiliateWebhookTest extends TestCase
{
    use RefreshDatabase;

    private string $webhookSecret;

    protected function setUp(): void
    {
        parent::setUp();

        $this->webhookSecret = 'whsec_'.base64_encode(random_bytes(24));

        config([
            'analytics.enabled' => false,
            'payments.polar.webhook_secret' => $this->webhookSecret,
            'payments.polar.server' => 'sandbox',
            'payments.polar.product_monthly' => 'prod_monthly',
            'payments.polar.product_yearly' => 'prod_yearly',
            'payments.polar.product_lifetime' => 'prod_lifetime',
        ]);

        Http::fake(['*' => Http::response([], 404)]);

        Affiliate::factory()->deal(CommissionModel::RecurringMonths, 2500, 12)->create(['code' => 'john']);
    }

    public function test_lifetime_purchase_with_referral_creates_pending_commission(): void
    {
        $this->postPolarWebhook($this->orderPaid('ord_life', 'purchase', 7900, ['affiliate' => 'john']))
            ->assertStatus(202);

        $commission = AffiliateCommission::query()->where('order_id', 'ord_life')->firstOrFail();

        $this->assertSame(1975, $commission->commission_amount);
        $this->assertSame(CommissionStatus::Pending, $commission->status);
        $this->assertSame('USD', $commission->currency);
        $this->assertSame('buyer@example.com', $commission->referral->customer_email);
        $this->assertDatabaseHas('licenses', ['provider_transaction_id' => 'chk_ord_life', 'plan' => 'lifetime']);
    }

    public function test_subscription_renewal_is_credited_to_the_original_affiliate(): void
    {
        $this->postPolarWebhook($this->orderPaid('ord_1', 'subscription_create', 699, ['affiliate' => 'john'], 'sub_1', 'prod_monthly'))
            ->assertStatus(202);
        $this->postPolarWebhook($this->orderPaid('ord_2', 'subscription_cycle', 699, [], 'sub_1', 'prod_monthly', '2026-11-05T10:00:00Z'))
            ->assertStatus(202);

        $this->assertSame(['ord_1', 'ord_2'], AffiliateCommission::query()->orderBy('id')->pluck('order_id')->all());
    }

    public function test_purchase_without_referral_records_nothing(): void
    {
        $this->postPolarWebhook($this->orderPaid('ord_plain', 'purchase', 7900))->assertStatus(202);
        $this->postPolarWebhook($this->orderPaid('ord_cycle', 'subscription_cycle', 699, [], 'sub_unknown', 'prod_monthly'))
            ->assertStatus(202);

        $this->assertSame(0, AffiliateCommission::query()->count());
        $this->assertDatabaseHas('licenses', ['provider_transaction_id' => 'chk_ord_plain']);
    }

    public function test_webhook_retry_records_one_commission(): void
    {
        $payload = $this->orderPaid('ord_retry', 'purchase', 7900, ['affiliate' => 'john']);

        $this->postPolarWebhook($payload)->assertStatus(202);
        $this->postPolarWebhook($payload)->assertStatus(202);

        $this->assertSame(1, AffiliateCommission::query()->count());
    }

    public function test_refund_reverses_commission(): void
    {
        $this->postPolarWebhook($this->orderPaid('ord_ref', 'purchase', 7900, ['affiliate' => 'john']))->assertStatus(202);

        $refund = $this->orderPaid('ord_ref', 'purchase', 7900, ['affiliate' => 'john']);
        $refund['type'] = 'order.refunded';
        $refund['data']['refunded_amount'] = 7900;
        $this->postPolarWebhook($refund)->assertStatus(202);

        $this->assertSame(CommissionStatus::Reversed, AffiliateCommission::query()->firstOrFail()->status);
    }

    public function test_affiliate_failure_does_not_block_fulfillment(): void
    {
        $engine = Mockery::mock(CommissionEngine::class);
        $engine->shouldReceive('recordSale')->andThrow(new \RuntimeException('boom'));
        $this->app->instance(CommissionEngine::class, $engine);

        $this->postPolarWebhook($this->orderPaid('ord_boom', 'purchase', 7900, ['affiliate' => 'john']))
            ->assertStatus(202);

        $this->assertDatabaseHas('licenses', ['provider_transaction_id' => 'chk_ord_boom', 'plan' => 'lifetime']);
    }

    /**
     * @param  array<string, string>  $metadata
     * @return array<string, mixed>
     */
    private function orderPaid(
        string $orderId,
        string $billingReason,
        int $netAmount,
        array $metadata = [],
        ?string $subscriptionId = null,
        string $productId = 'prod_lifetime',
        string $createdAt = '2026-10-05T10:00:00Z',
    ): array {
        return [
            'type' => 'order.paid',
            'data' => [
                'id' => $orderId,
                'checkout_id' => 'chk_'.$orderId,
                'billing_reason' => $billingReason,
                'subscription_id' => $subscriptionId,
                'customer_id' => 'cus_1',
                'customer' => ['id' => 'cus_1', 'email' => 'Buyer@Example.com', 'name' => 'Buyer'],
                'product_id' => $productId,
                'net_amount' => $netAmount,
                'currency' => 'usd',
                'metadata' => $metadata,
                'created_at' => $createdAt,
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
}
