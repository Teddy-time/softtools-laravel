<?php

namespace Tests\Feature;

use Tests\TestCase;

class AffiliateProgramPageTest extends TestCase
{
    public function test_affiliate_program_page_shows_terms_and_links_to_the_panel(): void
    {
        config([
            'affiliates.defaults' => ['rate_bp' => 3000, 'model' => 'recurring_months', 'recurring_months' => 12],
            'affiliates.cookie.days' => 60,
            'affiliates.hold_days' => 30,
            'affiliates.minimum_payout' => 2500,
        ]);

        $this->get('/affiliate-program')
            ->assertOk()
            ->assertSee('30% for 12 months')
            ->assertSee('60 days')
            ->assertSee('pending for 30 days')
            ->assertSee('$25.00')
            ->assertSee('Brand bidding')
            ->assertSee('Self-referrals')
            ->assertSee(url('/affiliates/apply'), false)
            ->assertSee(url('/affiliates/login'), false);
    }

    public function test_footer_sitemap_and_privacy_policy_mention_the_program(): void
    {
        $this->get('/')->assertOk()->assertSee(route('affiliate-program'), false);

        $this->get('/sitemap.xml')->assertOk()->assertSee('/affiliate-program');

        $this->get('/privacy-policy')
            ->assertOk()
            ->assertSee('Affiliate Referral Links')
            ->assertSee('affiliate_ref');
    }
}
