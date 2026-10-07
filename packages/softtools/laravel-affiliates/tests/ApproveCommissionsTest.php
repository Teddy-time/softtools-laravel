<?php

namespace SoftTools\Affiliates\Tests;

use Carbon\CarbonImmutable;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use SoftTools\Affiliates\Data\Refund;
use SoftTools\Affiliates\Data\Sale;
use SoftTools\Affiliates\Enums\CommissionStatus;
use SoftTools\Affiliates\Facades\Affiliates;
use SoftTools\Affiliates\Models\Affiliate;
use SoftTools\Affiliates\Models\AffiliateCommission;
use Tests\TestCase;

class ApproveCommissionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_commissions_become_owed_only_after_hold_period(): void
    {
        config(['affiliates.hold_days' => 30]);
        $this->travelTo(CarbonImmutable::parse('2026-01-01 12:00:00'));
        Affiliate::factory()->create(['code' => 'john']);

        $commission = Affiliates::recordSale(new Sale('polar', 'ord_1', 7900, 'USD', 'buyer@example.com', CarbonImmutable::now(), 'john'));

        $this->travel(29)->days();
        $this->artisan('affiliates:approve-commissions')->assertSuccessful();
        $this->assertSame(CommissionStatus::Pending, $commission->fresh()->status);

        $this->travel(1)->days();
        $this->artisan('affiliates:approve-commissions')->assertSuccessful();

        $fresh = $commission->fresh();
        $this->assertSame(CommissionStatus::Approved, $fresh->status);
        $this->assertNotNull($fresh->approved_at);
        $this->assertSame(1975, (int) AffiliateCommission::query()->owed()->sum('commission_amount'));
    }

    public function test_reversed_commissions_are_not_approved(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-01-01 12:00:00'));
        Affiliate::factory()->create(['code' => 'john']);

        $commission = Affiliates::recordSale(new Sale('polar', 'ord_1', 7900, 'USD', 'buyer@example.com', CarbonImmutable::now(), 'john'));
        Affiliates::recordRefund(new Refund('polar', 'ord_1'));

        $this->travel(60)->days();
        $this->artisan('affiliates:approve-commissions')->assertSuccessful();

        $this->assertSame(CommissionStatus::Reversed, $commission->fresh()->status);
    }

    public function test_command_is_scheduled_daily(): void
    {
        $events = collect($this->app->make(Schedule::class)->events())
            ->filter(fn ($event) => str_contains((string) $event->command, 'affiliates:approve-commissions'));

        $this->assertCount(1, $events);
        $this->assertSame('15 3 * * *', $events->first()->expression);
    }
}
