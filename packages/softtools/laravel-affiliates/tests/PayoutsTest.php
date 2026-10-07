<?php

namespace SoftTools\Affiliates\Tests;

use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use RuntimeException;
use SoftTools\Affiliates\Data\Refund;
use SoftTools\Affiliates\Data\Sale;
use SoftTools\Affiliates\Enums\CommissionStatus;
use SoftTools\Affiliates\Events\PayoutRecorded;
use SoftTools\Affiliates\Facades\Affiliates;
use SoftTools\Affiliates\Models\Affiliate;
use SoftTools\Affiliates\Models\AffiliateCommission;
use SoftTools\Affiliates\Payouts;
use Tests\TestCase;

class PayoutsTest extends TestCase
{
    use RefreshDatabase;

    private Affiliate $affiliate;

    private Payouts $payouts;

    protected function setUp(): void
    {
        parent::setUp();

        $this->affiliate = Affiliate::factory()->create(['code' => 'john', 'rate_bp' => 2500]);
        $this->payouts = app(Payouts::class);
    }

    public function test_payout_settles_owed_commissions_only(): void
    {
        Event::fake([PayoutRecorded::class]);

        $owed1 = $this->owedSale('ord_1', 8000);         // 2000
        $owed2 = $this->owedSale('ord_2', 4000);         // 1000
        $pending = $this->sale('ord_3', 8000);           // still in hold period
        $euro = $this->owedSale('ord_4', 8000, 'EUR');   // other currency

        $this->assertSame(['EUR' => 2000, 'USD' => 3000], collect($this->payouts->owedByCurrency($this->affiliate))->sortKeys()->all());

        $payout = $this->payouts->record($this->affiliate, 'usd', 'paypal', 'PP-123');

        $this->assertSame(3000, $payout->amount);
        $this->assertSame('USD', $payout->currency);
        $this->assertSame('paypal', $payout->method);

        foreach ([$owed1, $owed2] as $commission) {
            $commission->refresh();
            $this->assertSame(CommissionStatus::Paid, $commission->status);
            $this->assertSame($payout->id, $commission->payout_id);
            $this->assertNotNull($commission->paid_at);
        }

        $this->assertSame(CommissionStatus::Pending, $pending->fresh()->status);
        $this->assertSame(CommissionStatus::Approved, $euro->fresh()->status);
        $this->assertSame(3000, $this->affiliate->totalFor(CommissionStatus::Paid));
        Event::assertDispatched(PayoutRecorded::class);
    }

    public function test_nothing_can_be_paid_twice(): void
    {
        $this->owedSale('ord_1', 8000);
        $this->payouts->record($this->affiliate, 'USD');

        $this->expectException(RuntimeException::class);
        $this->payouts->record($this->affiliate, 'USD');
    }

    public function test_refund_after_payout_is_netted_off_the_next_payout(): void
    {
        $this->owedSale('ord_1', 8000);                    // 2000
        $this->payouts->record($this->affiliate, 'USD');

        Affiliates::recordRefund(new Refund('polar', 'ord_1')); // -2000 adjustment
        $this->owedSale('ord_2', 12000);                   // 3000

        $payout = $this->payouts->record($this->affiliate, 'USD');

        $this->assertSame(1000, $payout->amount);
        $this->assertSame(2, $payout->commissions()->count());
    }

    public function test_negative_balance_cannot_be_paid(): void
    {
        $this->owedSale('ord_1', 8000);
        $this->payouts->record($this->affiliate, 'USD');
        Affiliates::recordRefund(new Refund('polar', 'ord_1'));

        $this->assertSame(['USD' => -2000], $this->payouts->owedByCurrency($this->affiliate));

        $this->expectException(RuntimeException::class);
        $this->payouts->record($this->affiliate, 'USD');
    }

    public function test_owed_at_least_filters_by_minimum(): void
    {
        $small = Affiliate::factory()->create(['code' => 'small', 'rate_bp' => 2500]);
        $this->owedSale('ord_big', 20000);                 // john: 5000
        $this->owedSale('ord_small', 4000, code: 'small'); // small: 1000

        $ids = $this->payouts->whereOwedAtLeast(Affiliate::query(), 2500)->pluck('id')->all();

        $this->assertSame([$this->affiliate->id], $ids);
        $this->assertContains($small->id, $this->payouts->whereOwedAtLeast(Affiliate::query(), 0)->pluck('id')->all());
    }

    private function sale(string $orderId, int $amount, string $currency = 'USD', string $code = 'john'): AffiliateCommission
    {
        return Affiliates::recordSale(new Sale('polar', $orderId, $amount, $currency, 'buyer@example.com', CarbonImmutable::now(), $code));
    }

    private function owedSale(string $orderId, int $amount, string $currency = 'USD', string $code = 'john'): AffiliateCommission
    {
        $commission = $this->sale($orderId, $amount, $currency, $code);
        $commission->update(['status' => CommissionStatus::Approved, 'approved_at' => now()]);

        return $commission;
    }
}
