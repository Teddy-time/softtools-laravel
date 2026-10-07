<?php

namespace SoftTools\Affiliates\Tests;

use Carbon\CarbonImmutable;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use SoftTools\Affiliates\Data\Sale;
use SoftTools\Affiliates\Enums\CommissionStatus;
use SoftTools\Affiliates\Facades\Affiliates;
use SoftTools\Affiliates\Filament\Affiliate\Pages\PayoutDetails;
use SoftTools\Affiliates\Filament\Affiliate\Resources\Commissions\Pages\ListCommissions;
use SoftTools\Affiliates\Filament\Affiliate\Resources\Payouts\Pages\ListPayouts;
use SoftTools\Affiliates\Filament\Affiliate\Widgets\EarningsOverview;
use SoftTools\Affiliates\Filament\Affiliate\Widgets\PerformanceChart;
use SoftTools\Affiliates\Models\Affiliate;
use SoftTools\Affiliates\Models\AffiliateCommission;
use SoftTools\Affiliates\Payouts;
use Tests\TestCase;

class AffiliateDashboardTest extends TestCase
{
    use RefreshDatabase;

    private Affiliate $affiliate;

    private Affiliate $other;

    protected function setUp(): void
    {
        parent::setUp();

        config(['app.url' => 'https://softtools.test']);
        Filament::setCurrentPanel(Filament::getPanel('affiliates'));

        $this->affiliate = Affiliate::factory()->create(['code' => 'john', 'rate_bp' => 2500]);
        $this->other = Affiliate::factory()->create(['code' => 'other', 'rate_bp' => 5000]);

        $this->actingAs($this->affiliate, 'affiliate');
    }

    public function test_dashboard_shows_referral_link_and_deal(): void
    {
        $this->get('/affiliates')
            ->assertOk()
            ->assertSee('https://softtools.test/?ref=john')
            ->assertSee($this->affiliate->dealSummary());
    }

    public function test_earnings_overview_shows_only_own_balances(): void
    {
        $this->affiliate->clicks()->createMany([
            ['visitor_hash' => 'a', 'landing_url' => '/'],
            ['visitor_hash' => 'b', 'landing_url' => '/'],
        ]);

        $this->sale('ord_pending', 4000);                       // pending 10.00
        $this->owedSale('ord_paid', 8000);                      // 20.00, paid below
        app(Payouts::class)->record($this->affiliate, 'USD');
        $this->owedSale('ord_owed', 12000);                     // owed 30.00
        $this->owedSale('ord_other', 99800, code: 'other');     // other affiliate: 499.00

        Livewire::test(EarningsOverview::class)
            ->assertSee('$10.00')
            ->assertSee('$30.00')
            ->assertSee('$20.00')
            ->assertDontSee('$499.00')
            ->assertSeeInOrder(['Clicks (30 days)', '2'])
            ->assertSeeInOrder(['Sales', '3']);

        Livewire::test(PerformanceChart::class)->assertOk();
    }

    public function test_commissions_and_payouts_lists_are_scoped_to_the_affiliate(): void
    {
        $own = $this->owedSale('ord_1', 8000);
        $others = $this->owedSale('ord_2', 8000, code: 'other');

        Livewire::test(ListCommissions::class)
            ->assertCanSeeTableRecords([$own])
            ->assertCanNotSeeTableRecords([$others]);

        $ownPayout = app(Payouts::class)->record($this->affiliate, 'USD');
        $otherPayout = app(Payouts::class)->record($this->other, 'USD');

        Livewire::test(ListPayouts::class)
            ->assertCanSeeTableRecords([$ownPayout])
            ->assertCanNotSeeTableRecords([$otherPayout]);

        $this->get('/affiliates/commissions')->assertOk();
        $this->get('/affiliates/payouts')->assertOk();
    }

    public function test_affiliate_can_save_payout_details(): void
    {
        $this->get('/affiliates/payout-details')->assertOk();

        Livewire::test(PayoutDetails::class)
            ->fillForm(['payout_method' => 'paypal', 'payout_details' => 'john@paypal.test'])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->affiliate->refresh();
        $this->assertSame('paypal', $this->affiliate->payout_method);
        $this->assertSame('john@paypal.test', $this->affiliate->payout_details);
        $this->assertNotSame('john@paypal.test', $this->affiliate->getRawOriginal('payout_details'));

        Livewire::test(PayoutDetails::class)
            ->assertSchemaStateSet(['payout_method' => 'paypal', 'payout_details' => 'john@paypal.test'], 'form')
            ->fillForm(['payout_method' => 'bitcoin', 'payout_details' => 'x'])
            ->call('save')
            ->assertHasFormErrors(['payout_method']);
    }

    private function sale(string $orderId, int $amount, string $code = 'john'): AffiliateCommission
    {
        return Affiliates::recordSale(new Sale('polar', $orderId, $amount, 'USD', 'buyer-'.$orderId.'@example.com', CarbonImmutable::now(), $code));
    }

    private function owedSale(string $orderId, int $amount, string $code = 'john'): AffiliateCommission
    {
        $commission = $this->sale($orderId, $amount, $code);
        $commission->update(['status' => CommissionStatus::Approved, 'approved_at' => now()]);

        return $commission;
    }
}
