<?php

namespace SoftTools\Affiliates\Tests;

use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use SoftTools\Affiliates\Data\Refund;
use SoftTools\Affiliates\Data\Sale;
use SoftTools\Affiliates\Enums\CommissionStatus;
use SoftTools\Affiliates\Facades\Affiliates;
use SoftTools\Affiliates\Models\Affiliate;
use SoftTools\Affiliates\Models\AffiliateClick;

/**
 * One app serving several sites sets config('affiliates.site_id') per request.
 * The program is shared: one affiliate earns on every site.
 */
class SitesTest extends TestCase
{
    use RefreshDatabase;

    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);

        $app['config']->set('affiliates.enabled', true);
    }

    public function test_clicks_and_commissions_record_their_site(): void
    {
        $affiliate = Affiliate::factory()->create(['code' => 'john']);

        config(['affiliates.site_id' => 'a']);
        $this->get('/features?ref=john')->assertOk();
        $onA = $this->sale('order-a');

        config(['affiliates.site_id' => 'b']);
        $this->get('/features?ref=john')->assertOk();
        $onB = $this->sale('order-b');

        $this->assertSame(['a', 'b'], AffiliateClick::query()->orderBy('id')->pluck('site_id')->all());
        $this->assertSame(['a', 'b'], [$onA->site_id, $onB->site_id]);
        $this->assertSame(['a', 'b'], [$onA->referral->site_id, $onB->referral->site_id]);
        $this->assertSame(2, $affiliate->commissions()->count());
    }

    public function test_a_refund_adjustment_keeps_the_sale_site(): void
    {
        Affiliate::factory()->create(['code' => 'john']);

        config(['affiliates.site_id' => 'a']);
        $commission = $this->sale('order-a');
        $commission->forceFill(['status' => CommissionStatus::Paid])->save();

        config(['affiliates.site_id' => 'b']);
        Affiliates::recordRefund(new Refund(provider: 'polar', orderId: 'order-a', totalRefunded: 10000, refundedAt: CarbonImmutable::now()));

        $this->assertSame('a', $commission->adjustments()->sole()->site_id);
    }

    private function sale(string $orderId)
    {
        return Affiliates::recordSale(new Sale(
            provider: 'polar',
            orderId: $orderId,
            amount: 10000,
            currency: 'USD',
            customerEmail: "{$orderId}@example.com",
            paidAt: CarbonImmutable::now(),
            referralCode: 'john',
        ));
    }
}
