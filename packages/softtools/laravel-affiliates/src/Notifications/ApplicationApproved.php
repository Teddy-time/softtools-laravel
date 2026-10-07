<?php

namespace SoftTools\Affiliates\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use SoftTools\Affiliates\Models\Affiliate;
use SoftTools\Affiliates\Support\Links;
use SoftTools\Affiliates\Support\Money;

class ApplicationApproved extends Notification
{
    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(Affiliate $affiliate): MailMessage
    {
        $message = (new MailMessage)
            ->subject('Welcome to the '.config('app.name').' affiliate program')
            ->greeting("Hi {$affiliate->name},")
            ->line('Your affiliate account is approved. Here is your referral link:')
            ->line($affiliate->referralUrl())
            ->line('Your commission: '.$affiliate->dealSummary().'.')
            ->line('Commissions become payable '.config('affiliates.hold_days').' days after each sale and are paid once your balance reaches '
                .Money::format((int) config('affiliates.minimum_payout')).'.');

        if ($affiliate->password === null && ($url = Links::setPassword())) {
            $message->line('Your account was created for you. Set a password to log in and track your earnings:')
                ->action('Set your password', $url);
        } elseif ($url = Links::panel()) {
            $message->action('Open your dashboard', $url);
        }

        if ($terms = Links::terms()) {
            $message->line("Please keep to the affiliate terms: {$terms}");
        }

        return $message;
    }
}
