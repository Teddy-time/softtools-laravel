<?php

namespace SoftTools\Affiliates\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;
use SoftTools\Affiliates\Models\Affiliate;
use SoftTools\Affiliates\Support\Links;

/**
 * Sent to the admin address when an applicant has verified their email.
 */
class NewApplication extends Notification
{
    public function __construct(
        public readonly Affiliate $affiliate,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $affiliate = $this->affiliate;

        $message = (new MailMessage)
            ->subject("New affiliate application: {$affiliate->name}")
            ->line("{$affiliate->name} ({$affiliate->email}) has applied to the affiliate program.")
            ->line('Website: '.($affiliate->website ?: 'not given'))
            ->line('Audience size: '.($affiliate->audience_size ?: 'not given'));

        foreach (Affiliate::SOCIAL_LINK_PLATFORMS as $key => [$label]) {
            $link = $affiliate->social_links[$key] ?? null;

            if (filled($link)) {
                $message->line("{$label}: {$link}");
            }
        }

        $message->line('How they will promote: '.Str::limit((string) $affiliate->promotion_plan, 500));

        if ($url = Links::adminAffiliate($affiliate)) {
            $message->action('Review application', $url);
        }

        return $message;
    }
}
