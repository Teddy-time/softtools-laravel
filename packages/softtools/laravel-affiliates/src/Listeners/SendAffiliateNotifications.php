<?php

namespace SoftTools\Affiliates\Listeners;

use Illuminate\Auth\Events\Verified;
use Illuminate\Events\Dispatcher;
use Illuminate\Support\Facades\Notification;
use SoftTools\Affiliates\Enums\AffiliateStatus;
use SoftTools\Affiliates\Events\AffiliateApproved;
use SoftTools\Affiliates\Events\PayoutRecorded;
use SoftTools\Affiliates\Models\Affiliate;
use SoftTools\Affiliates\Notifications\ApplicationApproved;
use SoftTools\Affiliates\Notifications\ApplicationReceived;
use SoftTools\Affiliates\Notifications\NewApplication;
use SoftTools\Affiliates\Notifications\PayoutSent;
use Throwable;

/**
 * Mail failures are reported but never break the admin action or signup that triggered them.
 */
class SendAffiliateNotifications
{
    public function subscribe(Dispatcher $events): void
    {
        $events->listen(Verified::class, [self::class, 'handleVerified']);
        $events->listen(AffiliateApproved::class, [self::class, 'handleApproved']);
        $events->listen(PayoutRecorded::class, [self::class, 'handlePayoutRecorded']);
    }

    public function handleVerified(Verified $event): void
    {
        $affiliate = $event->user;

        if (! $affiliate instanceof Affiliate || $affiliate->status !== AffiliateStatus::Pending) {
            return;
        }

        $this->send(function () use ($affiliate) {
            $affiliate->notify(new ApplicationReceived);

            if ($adminEmail = config('affiliates.notifications.admin_email')) {
                Notification::route('mail', $adminEmail)->notify(new NewApplication($affiliate));
            }
        });
    }

    public function handleApproved(AffiliateApproved $event): void
    {
        $this->send(fn () => $event->affiliate->notify(new ApplicationApproved));
    }

    public function handlePayoutRecorded(PayoutRecorded $event): void
    {
        $this->send(fn () => $event->payout->affiliate->notify(new PayoutSent($event->payout)));
    }

    protected function send(callable $callback): void
    {
        if (! config('affiliates.enabled') || ! config('affiliates.notifications.enabled', true)) {
            return;
        }

        try {
            $callback();
        } catch (Throwable $e) {
            report($e);
        }
    }
}
