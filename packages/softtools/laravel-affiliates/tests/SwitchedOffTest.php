<?php

namespace SoftTools\Affiliates\Tests;

use Carbon\CarbonImmutable;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use SoftTools\Affiliates\Data\Sale;
use SoftTools\Affiliates\Facades\Affiliates;
use SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\AffiliateResource;
use SoftTools\Affiliates\Models\Affiliate;
use SoftTools\Affiliates\Models\AffiliateClick;
use SoftTools\Affiliates\Models\AffiliateCommission;
use SoftTools\Affiliates\Tests\Fixtures\User;

/**
 * Boots the test app with AFFILIATES_ENABLED=false, as a site without an affiliate program would.
 */
class SwitchedOffTest extends TestCase
{
    use RefreshDatabase;

    /** @var array{0: string|false, 1: mixed, 2: mixed} */
    private array $previousEnv;

    protected function setUp(): void
    {
        $this->previousEnv = $this->setEnv('false');

        parent::setUp();
    }

    protected function tearDown(): void
    {
        parent::tearDown();

        $this->restoreEnv($this->previousEnv);
    }

    public function test_affiliates_are_off_unless_switched_on(): void
    {
        $previous = $this->setEnv(null);
        $config = require __DIR__.'/../config/affiliates.php';
        $this->restoreEnv($previous);

        $this->assertFalse($config['enabled']);
    }

    public function test_referral_links_are_not_tracked(): void
    {
        Affiliate::factory()->create(['code' => 'john']);

        $this->get('/features?ref=john')->assertOk()->assertCookieMissing('affiliate_ref');

        $this->assertSame(0, AffiliateClick::query()->count());
        $this->assertFalse(Affiliates::enabled());
        $this->assertSame([], Affiliates::checkoutMetadata(Request::create('/pricing', 'GET', ['ref' => 'john'])));
    }

    public function test_sales_and_refunds_record_nothing(): void
    {
        Affiliate::factory()->create(['code' => 'john']);

        $commission = Affiliates::recordSale(new Sale(
            provider: 'polar',
            orderId: 'order-1',
            amount: 1000,
            currency: 'USD',
            customerEmail: 'buyer@example.com',
            paidAt: CarbonImmutable::now(),
            referralCode: 'john',
        ));

        $this->assertNull($commission);
        $this->assertSame(0, AffiliateCommission::query()->count());
    }

    public function test_no_panel_admin_screens_or_scheduled_job(): void
    {
        $this->get('/affiliates/login')->assertNotFound();
        $this->get('/affiliates/apply')->assertNotFound();

        $this->actingAs(User::admin());
        $this->get('/admin/affiliates')->assertNotFound();
        $this->get('/admin/payouts')->assertNotFound();
        $this->assertFalse(AffiliateResource::canAccess());

        $scheduled = collect($this->app->make(Schedule::class)->events())
            ->filter(fn ($event) => str_contains((string) $event->command, 'affiliates:approve-commissions'));

        $this->assertCount(0, $scheduled);
    }

    public function test_the_program_can_be_switched_on_per_request(): void
    {
        // An app serving several sites sets this per request for the current site.
        config(['affiliates.enabled' => true]);
        Affiliate::factory()->create(['code' => 'john']);

        $this->get('/affiliates/login')->assertOk();
        $this->get('/features?ref=john')->assertOk()->assertCookie('affiliate_ref');
        $this->assertSame(1, AffiliateClick::query()->count());
    }

    /**
     * @return array{0: string|false, 1: mixed, 2: mixed}
     */
    private function setEnv(?string $value): array
    {
        $previous = [getenv('AFFILIATES_ENABLED'), $_ENV['AFFILIATES_ENABLED'] ?? null, $_SERVER['AFFILIATES_ENABLED'] ?? null];

        if ($value === null) {
            putenv('AFFILIATES_ENABLED');
            unset($_ENV['AFFILIATES_ENABLED'], $_SERVER['AFFILIATES_ENABLED']);
        } else {
            putenv("AFFILIATES_ENABLED={$value}");
            $_ENV['AFFILIATES_ENABLED'] = $_SERVER['AFFILIATES_ENABLED'] = $value;
        }

        return $previous;
    }

    /**
     * @param  array{0: string|false, 1: mixed, 2: mixed}  $previous
     */
    private function restoreEnv(array $previous): void
    {
        [$env, $envConst, $server] = $previous;

        $env === false ? putenv('AFFILIATES_ENABLED') : putenv("AFFILIATES_ENABLED={$env}");

        if ($envConst === null) {
            unset($_ENV['AFFILIATES_ENABLED']);
        } else {
            $_ENV['AFFILIATES_ENABLED'] = $envConst;
        }

        if ($server === null) {
            unset($_SERVER['AFFILIATES_ENABLED']);
        } else {
            $_SERVER['AFFILIATES_ENABLED'] = $server;
        }
    }
}
