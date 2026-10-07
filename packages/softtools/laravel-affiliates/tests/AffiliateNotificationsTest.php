<?php

namespace SoftTools\Affiliates\Tests;

use Carbon\CarbonImmutable;
use Filament\Facades\Filament;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Notifications\ChannelManager;
use InvalidArgumentException;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Notification;
use SoftTools\Affiliates\Data\Sale;
use SoftTools\Affiliates\Enums\CommissionStatus;
use SoftTools\Affiliates\Facades\Affiliates;
use SoftTools\Affiliates\Models\Affiliate;
use SoftTools\Affiliates\Notifications\ApplicationApproved;
use SoftTools\Affiliates\Notifications\ApplicationReceived;
use SoftTools\Affiliates\Notifications\NewApplication;
use SoftTools\Affiliates\Notifications\PayoutSent;
use SoftTools\Affiliates\Payouts;
use Tests\TestCase;

class AffiliateNotificationsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config(['app.url' => 'https://softtools.test', 'affiliates.notifications.admin_email' => 'boss@softtools.test']);
        Filament::setCurrentPanel(Filament::getPanel('affiliates'));
        Notification::fake();
    }

    public function test_verifying_email_confirms_application_and_alerts_admin(): void
    {
        $affiliate = Affiliate::factory()->pending()->unverified()->create(['name' => 'Jane', 'website' => 'https://jane.test']);

        $this->actingAs($affiliate, 'affiliate')
            ->get(Filament::getVerifyEmailUrl($affiliate))
            ->assertRedirect();

        $this->assertTrue($affiliate->fresh()->hasVerifiedEmail());
        Notification::assertSentTo($affiliate, ApplicationReceived::class);
        Notification::assertSentOnDemand(NewApplication::class, function (NewApplication $notification, array $channels, AnonymousNotifiable $notifiable) use ($affiliate) {
            $mail = $notification->toMail($notifiable);

            return $notifiable->routes['mail'] === 'boss@softtools.test'
                && $notification->affiliate->is($affiliate)
                && str_contains((string) $mail->actionUrl, "/admin/affiliates/{$affiliate->id}");
        });
    }

    public function test_admin_alert_is_skipped_without_admin_email(): void
    {
        config(['affiliates.notifications.admin_email' => null]);
        $affiliate = Affiliate::factory()->pending()->unverified()->create();

        event(new Verified($affiliate));

        Notification::assertSentTo($affiliate, ApplicationReceived::class);
        Notification::assertSentOnDemandTimes(NewApplication::class, 0);
    }

    public function test_verification_of_an_already_approved_affiliate_sends_nothing(): void
    {
        $affiliate = Affiliate::factory()->unverified()->create();
        Notification::fake();

        event(new Verified($affiliate));

        Notification::assertNothingSent();
    }

    public function test_approval_sends_welcome_email_with_referral_link(): void
    {
        $affiliate = Affiliate::factory()->pending()->create(['code' => 'jane']);

        $affiliate->approve();

        Notification::assertSentTo($affiliate, ApplicationApproved::class, function (ApplicationApproved $notification) use ($affiliate) {
            $mail = $notification->toMail($affiliate->fresh());

            return in_array('https://softtools.test/?ref=jane', $mail->introLines, true)
                && str_ends_with((string) $mail->actionUrl, '/affiliates');
        });
    }

    public function test_affiliate_created_by_admin_is_invited_to_set_a_password(): void
    {
        Artisan::call('affiliates:create', ['email' => 'partner@example.com', '--code' => 'partner']);

        $affiliate = Affiliate::query()->where('email', 'partner@example.com')->sole();

        Notification::assertSentTo($affiliate, ApplicationApproved::class, function (ApplicationApproved $notification) use ($affiliate) {
            $mail = $notification->toMail($affiliate);

            return $mail->actionText === 'Set your password'
                && str_contains((string) $mail->actionUrl, '/affiliates/password-reset/request');
        });
    }

    public function test_recording_a_payout_emails_the_affiliate(): void
    {
        $affiliate = Affiliate::factory()->create(['code' => 'jane', 'rate_bp' => 2500]);
        Affiliates::recordSale(new Sale('polar', 'ord_1', 8000, 'USD', 'buyer@example.com', CarbonImmutable::now(), 'jane'))
            ->update(['status' => CommissionStatus::Approved]);

        $payout = app(Payouts::class)->record($affiliate, 'USD', 'paypal', 'PP-42');

        Notification::assertSentTo($affiliate, PayoutSent::class, function (PayoutSent $notification) use ($affiliate, $payout) {
            $mail = $notification->toMail($affiliate);

            return $notification->payout->is($payout)
                && $mail->subject === 'We sent you $20.00'
                && in_array('Payment reference: PP-42', $mail->introLines, true);
        });
    }

    public function test_notifications_can_be_disabled(): void
    {
        config(['affiliates.notifications.enabled' => false]);

        Affiliate::factory()->pending()->create()->approve();

        Notification::assertNothingSent();
    }

    public function test_mail_failure_does_not_block_approval(): void
    {
        Notification::swap(new ChannelManager(app()));
        Exceptions::fake();
        config(['mail.default' => 'missing-mailer']);

        $affiliate = Affiliate::factory()->pending()->create();
        $affiliate->approve();

        $this->assertTrue($affiliate->fresh()->isApproved());
        Exceptions::assertReported(InvalidArgumentException::class);
    }
}
