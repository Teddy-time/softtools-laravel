<?php

namespace SoftTools\Affiliates\Tests;

use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use SoftTools\Affiliates\Data\Refund;
use SoftTools\Affiliates\Data\Sale;
use SoftTools\Affiliates\Enums\CommissionModel;
use SoftTools\Affiliates\Enums\CommissionStatus;
use SoftTools\Affiliates\Enums\CommissionType;
use SoftTools\Affiliates\Events\CommissionAdjusted;
use SoftTools\Affiliates\Events\CommissionRecorded;
use SoftTools\Affiliates\Facades\Affiliates;
use SoftTools\Affiliates\Models\Affiliate;
use SoftTools\Affiliates\Models\AffiliateCommission;
use SoftTools\Affiliates\Models\AffiliateReferral;
use Tests\TestCase;

class CommissionEngineTest extends TestCase
{
    use RefreshDatabase;

    private CarbonImmutable $start;

    protected function setUp(): void
    {
        parent::setUp();

        $this->start = CarbonImmutable::parse('2026-01-15 10:00:00', 'UTC');
        config(['affiliates.hold_days' => 30]);
    }

    public function test_calculation_rounds_half_up(): void
    {
        $this->assertSame(175, AffiliateCommission::calculate(699, 2500));   // 174.75
        $this->assertSame(1975, AffiliateCommission::calculate(7900, 2500));
        $this->assertSame(0, AffiliateCommission::calculate(0, 2500));
        $this->assertSame(0, AffiliateCommission::calculate(1000, 0));
    }

    public function test_first_sale_with_code_creates_referral_and_pending_commission(): void
    {
        Event::fake([CommissionRecorded::class]);
        $affiliate = $this->affiliate(CommissionModel::RecurringMonths, 3000, 12);

        $commission = Affiliates::recordSale($this->sale('ord_1', 699, code: 'john', subscription: 'sub_1'));

        $this->assertNotNull($commission);
        $this->assertSame($affiliate->id, $commission->affiliate_id);
        $this->assertSame(210, $commission->commission_amount); // 30% of 6.99 = 2.097
        $this->assertSame(CommissionStatus::Pending, $commission->status);
        $this->assertSame('USD', $commission->currency);
        $this->assertTrue($commission->available_at->equalTo($this->start->addDays(30)));

        $referral = $commission->referral;
        $this->assertSame('sub_1', $referral->subscription_id);
        $this->assertSame('buyer@example.com', $referral->customer_email);
        $this->assertSame(3000, $referral->rate_bp);
        $this->assertSame(CommissionModel::RecurringMonths, $referral->model);
        $this->assertSame(12, $referral->recurring_months);

        Event::assertDispatched(CommissionRecorded::class);
    }

    public function test_sale_without_code_or_known_subscription_is_ignored(): void
    {
        $this->affiliate();

        $this->assertNull(Affiliates::recordSale($this->sale('ord_1', 699)));
        $this->assertNull(Affiliates::recordSale($this->sale('ord_2', 699, code: 'nobody')));
        $this->assertSame(0, AffiliateCommission::query()->count());
    }

    public function test_same_order_is_recorded_once(): void
    {
        $this->affiliate();

        $first = Affiliates::recordSale($this->sale('ord_1', 7900, code: 'john'));
        $second = Affiliates::recordSale($this->sale('ord_1', 7900, code: 'john'));

        $this->assertSame($first->id, $second->id);
        $this->assertSame(1, AffiliateCommission::query()->count());
        $this->assertSame(1, AffiliateReferral::query()->count());
    }

    public function test_first_payment_model_ignores_renewals(): void
    {
        $this->affiliate(CommissionModel::FirstPayment);

        $this->assertNotNull(Affiliates::recordSale($this->sale('ord_1', 699, code: 'john', subscription: 'sub_1')));
        $this->assertNull(Affiliates::recordSale($this->sale('ord_2', 699, subscription: 'sub_1', at: $this->start->addMonth())));
    }

    public function test_recurring_months_pays_within_cap_only(): void
    {
        $this->affiliate(CommissionModel::RecurringMonths, 2500, 12);

        Affiliates::recordSale($this->sale('ord_0', 699, code: 'john', subscription: 'sub_1'));

        for ($month = 1; $month <= 13; $month++) {
            Affiliates::recordSale($this->sale('ord_'.$month, 699, subscription: 'sub_1', at: $this->start->addMonths($month)));
        }

        // Months 0..11 earn; months 12 and 13 do not.
        $this->assertSame(12, AffiliateCommission::query()->count());
    }

    public function test_yearly_plan_under_month_caps(): void
    {
        $this->affiliate(CommissionModel::RecurringMonths, 2500, 12);
        Affiliates::recordSale($this->sale('y_0', 4900, code: 'john', subscription: 'sub_y'));
        $this->assertNull(Affiliates::recordSale($this->sale('y_1', 4900, subscription: 'sub_y', at: $this->start->addYear())));

        $other = $this->affiliate(CommissionModel::RecurringMonths, 2500, 24, code: 'jane');
        Affiliates::recordSale($this->sale('z_0', 4900, code: 'jane', subscription: 'sub_z'));
        $this->assertNotNull(Affiliates::recordSale($this->sale('z_1', 4900, subscription: 'sub_z', at: $this->start->addYear())));
        $this->assertNull(Affiliates::recordSale($this->sale('z_2', 4900, subscription: 'sub_z', at: $this->start->addYears(2))));

        $this->assertSame(2, $other->commissions()->count());
    }

    public function test_lifetime_model_pays_every_renewal(): void
    {
        $this->affiliate(CommissionModel::RecurringLifetime);

        Affiliates::recordSale($this->sale('ord_0', 4900, code: 'john', subscription: 'sub_1'));

        $this->assertNotNull(Affiliates::recordSale($this->sale('ord_5y', 4900, subscription: 'sub_1', at: $this->start->addYears(5))));
    }

    public function test_deal_is_copied_at_referral_time(): void
    {
        $affiliate = $this->affiliate(CommissionModel::RecurringLifetime, 2500);

        Affiliates::recordSale($this->sale('ord_0', 1000, code: 'john', subscription: 'sub_old'));

        $affiliate->update(['rate_bp' => 5000, 'model' => CommissionModel::FirstPayment]);

        $renewal = Affiliates::recordSale($this->sale('ord_1', 1000, subscription: 'sub_old', at: $this->start->addMonth()));
        $this->assertSame(250, $renewal->commission_amount);

        $newCustomer = Affiliates::recordSale($this->sale('ord_new', 1000, code: 'john', subscription: 'sub_new', email: 'new@example.com'));
        $this->assertSame(500, $newCustomer->commission_amount);
    }

    public function test_suspended_affiliate_earns_nothing_on_renewals(): void
    {
        $affiliate = $this->affiliate(CommissionModel::RecurringLifetime);
        Affiliates::recordSale($this->sale('ord_0', 699, code: 'john', subscription: 'sub_1'));

        $affiliate->update(['status' => 'suspended']);

        $this->assertNull(Affiliates::recordSale($this->sale('ord_1', 699, subscription: 'sub_1', at: $this->start->addMonth())));
    }

    public function test_self_referral_is_blocked(): void
    {
        $this->affiliate(email: 'buyer@example.com');

        $this->assertNull(Affiliates::recordSale($this->sale('ord_1', 7900, code: 'john', email: 'Buyer@Example.com')));
        $this->assertSame(0, AffiliateReferral::query()->count());
    }

    public function test_zero_amount_sale_is_ignored(): void
    {
        $this->affiliate();

        $this->assertNull(Affiliates::recordSale($this->sale('ord_free', 0, code: 'john')));
    }

    public function test_full_refund_reverses_pending_commission(): void
    {
        Event::fake([CommissionAdjusted::class]);
        $this->affiliate();
        Affiliates::recordSale($this->sale('ord_1', 7900, code: 'john'));

        $commission = Affiliates::recordRefund(new Refund('polar', 'ord_1'));

        $this->assertSame(CommissionStatus::Reversed, $commission->status);
        $this->assertNotNull($commission->reversed_at);
        Event::assertDispatched(CommissionAdjusted::class);
    }

    public function test_partial_refund_reduces_pending_commission_and_is_idempotent(): void
    {
        $this->affiliate(rateBp: 2500);
        Affiliates::recordSale($this->sale('ord_1', 8000, code: 'john'));

        Affiliates::recordRefund(new Refund('polar', 'ord_1', totalRefunded: 2000));
        $commission = Affiliates::recordRefund(new Refund('polar', 'ord_1', totalRefunded: 2000));

        $this->assertSame(CommissionStatus::Pending, $commission->status);
        $this->assertSame(1500, $commission->commission_amount); // 25% of 60.00
        $this->assertSame(2000, $commission->refunded_amount);
    }

    public function test_refund_after_payout_creates_negative_adjustments(): void
    {
        $this->affiliate(rateBp: 2500);
        $sale = Affiliates::recordSale($this->sale('ord_1', 8000, code: 'john'));
        $sale->update(['status' => CommissionStatus::Paid, 'paid_at' => now()]);

        Affiliates::recordRefund(new Refund('polar', 'ord_1', totalRefunded: 4000));
        Affiliates::recordRefund(new Refund('polar', 'ord_1', totalRefunded: 4000));
        Affiliates::recordRefund(new Refund('polar', 'ord_1'));

        $adjustments = AffiliateCommission::query()->where('type', CommissionType::Adjustment)->orderBy('id')->get();

        $this->assertSame([-1000, -1000], $adjustments->pluck('commission_amount')->all());
        $this->assertTrue($adjustments->every(fn ($a) => $a->status === CommissionStatus::Approved && $a->parent_id === $sale->id));
        $this->assertSame(CommissionStatus::Paid, $sale->fresh()->status);
        $this->assertSame(-2000, (int) AffiliateCommission::query()->owed()->sum('commission_amount'));
    }

    public function test_refund_for_unknown_order_is_ignored(): void
    {
        $this->assertNull(Affiliates::recordRefund(new Refund('polar', 'missing')));
    }

    private function affiliate(
        CommissionModel $model = CommissionModel::RecurringMonths,
        int $rateBp = 2500,
        ?int $months = 12,
        string $code = 'john',
        ?string $email = null,
    ): Affiliate {
        return Affiliate::factory()
            ->deal($model, $rateBp, $months)
            ->create(array_filter(['code' => $code, 'email' => $email]));
    }

    private function sale(
        string $orderId,
        int $amount,
        ?string $code = null,
        ?string $subscription = null,
        ?CarbonImmutable $at = null,
        string $email = 'buyer@example.com',
    ): Sale {
        return new Sale(
            provider: 'polar',
            orderId: $orderId,
            amount: $amount,
            currency: 'usd',
            customerEmail: $email,
            paidAt: $at ?? $this->start,
            referralCode: $code,
            subscriptionId: $subscription,
        );
    }
}
