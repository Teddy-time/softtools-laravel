<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Carbon\CarbonImmutable;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use SoftTools\Affiliates\Data\Sale;
use SoftTools\Affiliates\Enums\CommissionStatus;
use SoftTools\Affiliates\Facades\Affiliates;
use SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\Pages\ListAffiliates;
use SoftTools\Affiliates\Filament\Admin\Resources\Payouts\Pages\ListPayouts;
use SoftTools\Affiliates\Models\Affiliate;
use SoftTools\Affiliates\Models\AffiliatePayout;
use SoftTools\Affiliates\Payouts;
use Tests\TestCase;

class PayoutAdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['affiliates.minimum_payout' => 2500]);
        $this->actingAs(User::factory()->admin()->withMfa()->create());
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_ready_to_pay_tab_lists_balances_above_minimum(): void
    {
        $big = $this->affiliateOwed('big', 20000);    // owes 50.00
        $small = $this->affiliateOwed('small', 4000); // owes 10.00

        Livewire::test(ListAffiliates::class)
            ->set('activeTab', 'owed')
            ->assertCanSeeTableRecords([$big])
            ->assertCanNotSeeTableRecords([$small]);
    }

    public function test_record_payout_action_settles_balance(): void
    {
        $affiliate = $this->affiliateOwed('big', 20000, ['payout_method' => 'paypal', 'payout_details' => 'pay@me.test']);

        Livewire::test(ListAffiliates::class)
            ->assertTableActionVisible('recordPayout', $affiliate)
            ->callTableAction('recordPayout', $affiliate, data: [
                'currency' => 'USD',
                'reference' => 'PP-999',
                'paid_at' => now()->toDateTimeString(),
            ])
            ->assertHasNoTableActionErrors();

        $payout = AffiliatePayout::query()->sole();
        $this->assertSame(5000, $payout->amount);
        $this->assertSame('PP-999', $payout->reference);
        $this->assertSame('paypal', $payout->method);
        $this->assertSame([], app(Payouts::class)->owedByCurrency($affiliate));

        Livewire::test(ListAffiliates::class)->assertTableActionHidden('recordPayout', $affiliate->fresh());
    }

    public function test_owed_csv_lists_affiliates_to_pay(): void
    {
        $this->affiliateOwed('big', 20000, ['name' => 'Big Partner', 'payout_method' => 'wise', 'payout_details' => '=HYPERLINK("x")']);
        $this->affiliateOwed('small', 4000);

        $csv = $this->capture(ListAffiliates::owedCsv());

        $this->assertStringContainsString('"Big Partner",', $csv);
        $this->assertStringContainsString(',USD,50.00', $csv);
        $this->assertStringContainsString("'=HYPERLINK", $csv);
        $this->assertStringNotContainsString('small', $csv);

        Livewire::test(ListAffiliates::class)
            ->callAction('exportOwed')
            ->assertFileDownloaded('affiliates-owed-'.now()->format('Y-m-d').'.csv');
    }

    public function test_payout_pages_and_export(): void
    {
        $affiliate = $this->affiliateOwed('big', 20000, ['name' => 'Big Partner']);
        $payout = app(Payouts::class)->record($affiliate, 'USD', reference: 'PP-1');

        $this->get('/admin/payouts')->assertOk()->assertSee('Big Partner');
        $this->get("/admin/payouts/{$payout->id}")->assertOk()->assertSee('PP-1');
        $this->get("/admin/affiliates/{$affiliate->id}")->assertOk();

        $csv = $this->capture(ListPayouts::csv());
        $this->assertStringContainsString('"Big Partner",', $csv);
        $this->assertStringContainsString(',USD,50.00,', $csv);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function affiliateOwed(string $code, int $saleAmount, array $attributes = []): Affiliate
    {
        $affiliate = Affiliate::factory()->create(['code' => $code, 'rate_bp' => 2500, ...$attributes]);

        Affiliates::recordSale(new Sale('polar', 'ord_'.$code, $saleAmount, 'USD', 'buyer@example.com', CarbonImmutable::now(), $code))
            ->update(['status' => CommissionStatus::Approved, 'approved_at' => now()]);

        return $affiliate;
    }

    private function capture(\Symfony\Component\HttpFoundation\StreamedResponse $response): string
    {
        ob_start();
        $response->sendContent();

        return (string) ob_get_clean();
    }
}
