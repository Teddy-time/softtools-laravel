<?php

namespace SoftTools\Affiliates\Tests;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use SoftTools\Affiliates\Facades\Affiliates;
use SoftTools\Affiliates\Models\Affiliate;
use SoftTools\Affiliates\Models\AffiliateClick;
use Tests\TestCase;

class ReferralTrackingTest extends TestCase
{
    use RefreshDatabase;

    public function test_approved_code_sets_cookie_and_logs_click(): void
    {
        $affiliate = Affiliate::factory()->create(['code' => 'john']);

        $this->get('/features?ref=JOHN')
            ->assertOk()
            ->assertCookie('affiliate_ref', 'john');

        $this->assertSame(1, $affiliate->clicks()->count());
        $this->assertStringContainsString('/features', (string) $affiliate->clicks()->first()->landing_url);
    }

    public function test_repeat_visit_same_day_logs_one_click(): void
    {
        $affiliate = Affiliate::factory()->create(['code' => 'john']);

        $this->get('/features?ref=john');
        $this->get('/pricing?ref=john');

        $this->assertSame(1, $affiliate->clicks()->count());

        $this->travel(1)->days();
        $this->get('/features?ref=john');

        $this->assertSame(2, $affiliate->clicks()->count());
    }

    public function test_unknown_or_unapproved_codes_are_ignored(): void
    {
        Affiliate::factory()->pending()->create(['code' => 'pending1']);
        Affiliate::factory()->suspended()->create(['code' => 'suspended1']);

        foreach (['nobody', 'pending1', 'suspended1', 'bad code!'] as $code) {
            $this->get('/features?ref='.urlencode($code))->assertOk()->assertCookieMissing('affiliate_ref');
        }

        $this->assertSame(0, AffiliateClick::query()->count());
    }

    public function test_referral_code_prefers_url_over_cookie(): void
    {
        Affiliate::factory()->create(['code' => 'first']);
        Affiliate::factory()->create(['code' => 'second']);

        $fromCookie = Request::create('/pricing', 'GET', [], ['affiliate_ref' => 'first']);
        $fromUrl = Request::create('/pricing', 'GET', ['ref' => 'second'], ['affiliate_ref' => 'first']);

        $this->assertSame('first', Affiliates::referralCode($fromCookie));
        $this->assertSame('second', Affiliates::referralCode($fromUrl));
        $this->assertNull(Affiliates::referralCode(Request::create('/pricing')));
    }

    public function test_cookie_for_suspended_affiliate_is_ignored(): void
    {
        Affiliate::factory()->suspended()->create(['code' => 'gone']);

        $request = Request::create('/pricing', 'GET', [], ['affiliate_ref' => 'gone']);

        $this->assertNull(Affiliates::referralCode($request));
    }

    public function test_create_command_makes_approved_affiliate_with_deal(): void
    {
        $this->artisan('affiliates:create', [
            'email' => 'Jane@Example.com',
            '--name' => 'Jane',
            '--code' => 'Jane',
            '--rate' => '30',
            '--model' => 'first_payment',
        ])->assertSuccessful();

        $affiliate = Affiliate::query()->where('email', 'jane@example.com')->firstOrFail();

        $this->assertSame('jane', $affiliate->code);
        $this->assertSame(3000, $affiliate->rate_bp);
        $this->assertSame('first_payment', $affiliate->model->value);
        $this->assertNull($affiliate->recurring_months);
        $this->assertTrue($affiliate->isApproved());
    }

    public function test_create_command_uses_config_defaults(): void
    {
        $this->artisan('affiliates:create', ['email' => 'sam@example.com'])->assertSuccessful();

        $affiliate = Affiliate::query()->where('email', 'sam@example.com')->firstOrFail();

        $this->assertSame(2500, $affiliate->rate_bp);
        $this->assertSame('recurring_months', $affiliate->model->value);
        $this->assertSame(12, $affiliate->recurring_months);
        $this->assertMatchesRegularExpression(Affiliate::CODE_PATTERN, $affiliate->code);
    }

    public function test_create_command_rejects_duplicate_code(): void
    {
        Affiliate::factory()->create(['code' => 'taken']);

        $this->artisan('affiliates:create', ['email' => 'x@example.com', '--code' => 'taken'])->assertFailed();
    }
}
