<?php

namespace SoftTools\Affiliates\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use SoftTools\Affiliates\Enums\PayoutMethod;
use SoftTools\Affiliates\Models\Affiliate;
use SoftTools\Affiliates\Models\AffiliatePayout;
use SoftTools\Affiliates\Support\Links;
use SoftTools\Affiliates\Support\Money;

class PayoutSent extends Notification
{
    public function __construct(
        public readonly AffiliatePayout $payout,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(Affiliate $affiliate): MailMessage
    {
        $payout = $this->payout;
        $amount = Money::format($payout->amount, $payout->currency);
        $method = PayoutMethod::tryFrom((string) $payout->method)?->getLabel() ?? $payout->method;

        $message = (new MailMessage)
            ->subject("We sent you {$amount}")
            ->greeting("Hi {$affiliate->name},")
            ->line("We have sent your affiliate commission of {$amount}".($method ? " via {$method}" : '').'.');

        if ($payout->reference) {
            $message->line("Payment reference: {$payout->reference}");
        }

        $message->line('Thanks for sharing '.config('app.name').'!');

        if ($url = Links::panel('resources.payouts.index')) {
            $message->action('View your payouts', $url);
        }

        return $message;
    }
}
