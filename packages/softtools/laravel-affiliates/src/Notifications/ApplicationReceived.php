<?php

namespace SoftTools\Affiliates\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use SoftTools\Affiliates\Models\Affiliate;

class ApplicationReceived extends Notification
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
        return (new MailMessage)
            ->subject('We received your affiliate application')
            ->greeting("Hi {$affiliate->name},")
            ->line('Thanks for applying to the '.config('app.name').' affiliate program.')
            ->line('We review every application by hand and will email you as soon as a decision is made, usually within a couple of days.');
    }
}
