<?php

namespace Tests\Feature;

use App\Models\User;
use App\Payments\Providers\Paddle\PaddlePaymentProvider;
use App\Payments\Providers\Paddle\PaddleWebhookMapper;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use SoftTools\Affiliates\Enums\CommissionStatus;
use SoftTools\Affiliates\Models\Affiliate;
use SoftTools\Affiliates\Models\AffiliateCommission;
use Tests\TestCase;

class AffiliatePaddleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Affiliate::factory()->create(['code' => 'jane', 'rate_bp' => 2500]);
        User::factory()->create(['email' => 'buyer@example.com'])
            ->customer()->create(['paddle_id' => 'ctm_1', 'name' => 'Buyer', 'email' => 'buyer@example.com']);
    }

    public function test_checkout_carries_the_referral_code_in_custom_data(): void
    {
        config(['payments.paddle.price_monthly' => 'pri_monthly']);

        $this->app->instance('request', Request::create('/pricing', 'GET', ['ref' => 'jane']));
        $checkout = app(PaddlePaymentProvider::class)->checkout('monthly');
        $this->assertSame(['affiliate' => 'jane'], $checkout->payload->getCustomData());

        $this->app->instance('request', Request::create('/pricing'));
        $this->assertSame([], app(PaddlePaymentProvider::class)->checkout('monthly')->payload->getCustomData());
    }

    public function test_completed_transactions_earn_commission_including_renewals(): void
    {
        $mapper = app(PaddleWebhookMapper::class);

        $mapper->recordPaymentReceived($this->transaction('txn_1', 1100, 100, ['affiliate' => 'jane']));
        $mapper->recordPaymentReceived($this->transaction('txn_2', 1100, 100));

        $first = AffiliateCommission::query()->where('reference', 'txn_1')->sole();
        $this->assertSame('paddle', $first->provider);
        $this->assertSame(1000, $first->sale_amount);
        $this->assertSame(250, $first->commission_amount);
        $this->assertSame('jane', $first->affiliate->code);

        $this->assertSame(250, AffiliateCommission::query()->where('reference', 'txn_2')->sole()->commission_amount);
    }

    public function test_refund_adjustments_reverse_or_reduce_commission(): void
    {
        $mapper = app(PaddleWebhookMapper::class);
        $mapper->recordPaymentReceived($this->transaction('txn_1', 1100, 100, ['affiliate' => 'jane']));
        $mapper->recordPaymentReceived($this->transaction('txn_2', 2200, 200, ['affiliate' => 'jane'], subscriptionId: 'sub_2'));

        $mapper->recordPaymentRefunded($this->adjustment('txn_1', 'refund', 'pending_approval'));
        $this->assertSame(CommissionStatus::Pending, AffiliateCommission::query()->where('reference', 'txn_1')->sole()->status);

        $mapper->recordPaymentRefunded($this->adjustment('txn_1', 'refund', 'approved'));
        $this->assertSame(CommissionStatus::Reversed, AffiliateCommission::query()->where('reference', 'txn_1')->sole()->status);

        $mapper->recordPaymentRefunded($this->adjustment('txn_2', 'refund', 'approved', type: 'partial', subtotal: 1000));
        $partial = AffiliateCommission::query()->where('reference', 'txn_2')->sole();
        $this->assertSame(1000, $partial->refunded_amount);
        $this->assertSame(250, $partial->commission_amount);
    }

    public function test_unknown_customer_is_skipped_without_errors(): void
    {
        $payload = $this->transaction('txn_9', 1100, 100, ['affiliate' => 'jane']);
        $payload['data']['customer_id'] = 'ctm_unknown';

        app(PaddleWebhookMapper::class)->recordPaymentReceived($payload);

        $this->assertSame(0, AffiliateCommission::query()->count());
    }

    /**
     * @param  array<string, string>|null  $customData
     * @return array<string, mixed>
     */
    private function transaction(string $id, int $total, int $tax, ?array $customData = null, string $subscriptionId = 'sub_1'): array
    {
        return [
            'event_type' => 'transaction.completed',
            'data' => [
                'id' => $id,
                'status' => 'completed',
                'customer_id' => 'ctm_1',
                'subscription_id' => $subscriptionId,
                'currency_code' => 'USD',
                'origin' => $customData ? 'web' : 'subscription_recurring',
                'custom_data' => $customData,
                'billed_at' => now()->toIso8601String(),
                'details' => ['totals' => ['subtotal' => (string) ($total - $tax), 'tax' => (string) $tax, 'total' => (string) $total, 'currency_code' => 'USD']],
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function adjustment(string $transactionId, string $action, string $status, string $type = 'full', int $subtotal = 0): array
    {
        return [
            'event_type' => 'adjustment.updated',
            'data' => [
                'id' => 'adj_'.$transactionId.'_'.$status,
                'action' => $action,
                'type' => $type,
                'status' => $status,
                'transaction_id' => $transactionId,
                'totals' => ['subtotal' => (string) $subtotal, 'tax' => '0', 'total' => (string) $subtotal],
            ],
        ];
    }
}
