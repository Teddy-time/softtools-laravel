<?php

namespace SoftTools\Affiliates\Tests;

use Filament\Auth\Notifications\ResetPassword;
use Filament\Auth\Notifications\VerifyEmail;
use Filament\Auth\Pages\Login;
use Filament\Auth\Pages\PasswordReset\RequestPasswordReset;
use Filament\Facades\Filament;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use SoftTools\Affiliates\Enums\AffiliateStatus;
use SoftTools\Affiliates\Filament\Affiliate\Pages\Apply;
use SoftTools\Affiliates\Models\Affiliate;
use SoftTools\Affiliates\Tests\Fixtures\User;

class AffiliatePanelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Filament::setCurrentPanel(Filament::getPanel('affiliates'));
    }

    public function test_application_form_renders(): void
    {
        $this->get('/affiliates/apply')
            ->assertOk()
            ->assertSee('Apply to become an affiliate')
            ->assertSee('What is your primary promotional method?')
            ->assertSee('How large is your current audience or subscriber base?')
            ->assertSee('Other social profiles')
            ->assertSee('YouTube');
    }

    public function test_applying_creates_a_pending_affiliate_and_asks_for_email_verification(): void
    {
        Notification::fake();

        Livewire::test(Apply::class)
            ->fillForm([
                'name' => 'Jane Blogger',
                'email' => 'Jane@Example.com',
                'website' => 'https://jane.example.com',
                'social_links' => [
                    'youtube' => 'https://youtube.com/@jane',
                    'x' => 'https://x.com/jane',
                    'facebook' => '',
                    'instagram' => '',
                    'linkedin' => '',
                    'tiktok' => '',
                ],
                'audience_size' => '1k-10k',
                'promotion_plan' => 'I write a weekly newsletter about productivity software.',
                'password' => 'a-long-secret-password',
                'passwordConfirmation' => 'a-long-secret-password',
                'accept_terms' => true,
            ])
            ->call('register')
            ->assertHasNoFormErrors();

        $affiliate = Affiliate::query()->sole();
        $this->assertNotNull($affiliate->terms_accepted_at);

        $this->assertSame('jane@example.com', $affiliate->email);
        $this->assertSame(AffiliateStatus::Pending, $affiliate->status);
        $this->assertSame('https://jane.example.com', $affiliate->website);
        $this->assertSame([
            'youtube' => 'https://youtube.com/@jane',
            'x' => 'https://x.com/jane',
        ], $affiliate->social_links);
        $this->assertSame('1k-10k', $affiliate->audience_size);
        $this->assertTrue(Hash::check('a-long-secret-password', $affiliate->password));
        $this->assertNull($affiliate->email_verified_at);
        $this->assertSame(2500, $affiliate->rate_bp);
        $this->assertAuthenticatedAs($affiliate, 'affiliate');
        $this->assertGuest('web');
        Notification::assertSentTo($affiliate, VerifyEmail::class);
    }

    public function test_application_allows_empty_social_links(): void
    {
        Livewire::test(Apply::class)
            ->fillForm([
                'name' => 'Jane',
                'email' => 'jane@example.com',
                'website' => 'https://jane.example.com',
                'audience_size' => '1k-10k',
                'promotion_plan' => 'I write a weekly newsletter about productivity software.',
                'password' => 'a-long-secret-password',
                'passwordConfirmation' => 'a-long-secret-password',
                'accept_terms' => true,
            ])
            ->call('register')
            ->assertHasNoFormErrors();

        $this->assertNull(Affiliate::query()->sole()->social_links);
    }

    public function test_application_requires_website_audience_size_promotion_plan_and_terms(): void
    {
        Livewire::test(Apply::class)
            ->fillForm([
                'name' => 'Jane',
                'email' => 'jane@example.com',
                'password' => 'a-long-secret-password',
                'passwordConfirmation' => 'a-long-secret-password',
            ])
            ->call('register')
            ->assertHasFormErrors([
                'website' => 'required',
                'audience_size' => 'required',
                'promotion_plan' => 'required',
                'accept_terms' => 'accepted',
            ]);

        $this->assertSame(0, Affiliate::query()->count());
    }

    public function test_terms_checkbox_is_hidden_when_no_terms_page_is_configured(): void
    {
        config(['affiliates.terms' => null]);

        Livewire::test(Apply::class)
            ->assertFormFieldHidden('accept_terms')
            ->fillForm([
                'name' => 'Jane',
                'email' => 'jane@example.com',
                'website' => 'https://jane.example.com',
                'audience_size' => '1k-10k',
                'promotion_plan' => 'I review productivity tools on my YouTube channel.',
                'password' => 'a-long-secret-password',
                'passwordConfirmation' => 'a-long-secret-password',
            ])
            ->call('register')
            ->assertHasNoFormErrors();

        $this->assertNull(Affiliate::query()->sole()->terms_accepted_at);
    }

    public function test_unverified_applicant_is_asked_to_verify_email_first(): void
    {
        $this->actingAs(Affiliate::factory()->pending()->unverified()->create(), 'affiliate');

        $this->get('/affiliates')->assertRedirect('/affiliates/application-status');
        $this->get('/affiliates/application-status')->assertRedirect('/affiliates/email-verification/prompt');
        $this->get('/affiliates/email-verification/prompt')->assertOk();
    }

    public function test_pending_affiliate_waits_until_approved_then_reaches_dashboard(): void
    {
        $affiliate = Affiliate::factory()->pending()->create(['name' => 'Jane']);
        $this->actingAs($affiliate, 'affiliate');

        $this->get('/affiliates')->assertRedirect('/affiliates/application-status');
        $this->get('/affiliates/profile')->assertOk();
        $this->get('/affiliates/application-status')
            ->assertOk()
            ->assertSee('Application received')
            ->assertSee('Thanks for applying, Jane');

        $affiliate->approve();

        $this->get('/affiliates')->assertOk();
        $this->get('/affiliates/application-status')->assertRedirect('/affiliates');
    }

    public function test_suspended_affiliate_sees_suspension_notice(): void
    {
        $this->actingAs(Affiliate::factory()->suspended()->create(), 'affiliate');

        $this->get('/affiliates')->assertRedirect('/affiliates/application-status');
        $this->get('/affiliates/application-status')->assertOk()->assertSee('Account suspended');
    }

    public function test_profile_page_keeps_the_panel_navigation(): void
    {
        $this->actingAs(Affiliate::factory()->create(), 'affiliate');

        $this->get('/affiliates/profile')
            ->assertOk()
            ->assertSee('Payout details')
            ->assertSee('Commissions');
    }

    public function test_approved_affiliate_can_log_in(): void
    {
        $affiliate = Affiliate::factory()->create(['email' => 'jane@example.com']);

        Livewire::test(Login::class)
            ->fillForm(['email' => 'jane@example.com', 'password' => 'password'])
            ->call('authenticate')
            ->assertHasNoFormErrors();

        $this->assertAuthenticatedAs($affiliate, 'affiliate');
        $this->assertGuest('web');
    }

    public function test_rejected_applicant_cannot_log_in(): void
    {
        Affiliate::factory()->rejected()->create(['email' => 'jane@example.com']);

        Livewire::test(Login::class)
            ->fillForm(['email' => 'jane@example.com', 'password' => 'password'])
            ->call('authenticate')
            ->assertHasFormErrors(['email']);

        $this->assertGuest('affiliate');
    }

    public function test_panels_do_not_share_logins(): void
    {
        $this->actingAs(User::admin());
        $this->get('/affiliates')->assertRedirect('/affiliates/login');

        auth('web')->logout();

        $this->actingAs(Affiliate::factory()->create(), 'affiliate');
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_password_reset_uses_the_affiliate_broker(): void
    {
        Notification::fake();
        $affiliate = Affiliate::factory()->create(['email' => 'jane@example.com']);

        Livewire::test(RequestPasswordReset::class)
            ->fillForm(['email' => 'jane@example.com'])
            ->call('request')
            ->assertHasNoFormErrors();

        Notification::assertSentTo($affiliate, ResetPassword::class);
        $this->assertDatabaseHas('affiliate_password_reset_tokens', ['email' => 'jane@example.com']);
        $this->assertDatabaseCount('password_reset_tokens', 0);
    }

    public function test_completed_password_reset_verifies_the_email(): void
    {
        $affiliate = Affiliate::factory()->unverified()->create();

        event(new PasswordReset($affiliate));

        $this->assertTrue($affiliate->fresh()->hasVerifiedEmail());
    }
}
