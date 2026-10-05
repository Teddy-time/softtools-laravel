<?php

namespace App\Analytics\Providers\Reddit;

use App\Analytics\DTOs\ConversionEvent;
use App\Analytics\Enums\EventType;
use App\Analytics\Providers\AbstractTracker;
use App\Analytics\Support\Hasher;
use Illuminate\Support\Facades\Http;

/**
 * Reddit Pixel + Conversions API v3.
 * Dedup: metadata.conversion_id here === conversionId on the client rdt('track') call.
 *
 * @see https://ads-api.reddit.com/docs/v3/guides/programs/capi/direct-integration
 */
class RedditTracker extends AbstractTracker
{
    public const NAME = 'reddit';

    protected function clientRequiredKeys(): array
    {
        return ['pixel_id'];
    }

    protected function serverRequiredKeys(): array
    {
        return ['pixel_id', 'capi_token'];
    }

    public function clientConfig(): array
    {
        return [
            'pixelId' => (string) $this->config('pixel_id'),
        ];
    }

    public function send(ConversionEvent $event): void
    {
        Http::withToken((string) $this->config('capi_token'))
            ->acceptJson()
            ->timeout(5)
            ->retry(2, 200, throw: false)
            ->post($this->endpoint(), $this->payload($event))
            ->throw();
    }

    public function endpoint(): string
    {
        return str_replace(
            '{pixel_id}',
            rawurlencode((string) $this->config('pixel_id')),
            (string) $this->config('endpoint'),
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function payload(ConversionEvent $event): array
    {
        $metadata = array_filter([
            'conversion_id' => $event->eventId,
            'currency' => $event->currency ? strtoupper($event->currency) : null,
            'value' => $event->value,
            'item_count' => $event->contentIds !== [] ? count($event->contentIds) : null,
            'products' => $event->contentIds !== []
                ? array_map(fn (string $id) => ['id' => $id], $event->contentIds)
                : null,
        ], fn ($v) => $v !== null);

        // IP, user agent and the pixel uuid are sent as-is; Reddit only defines
        // hashing for email, phone, external id and MAIDs.
        $user = array_filter([
            'email' => Hasher::hash(static::canonicalEmail($event->user->email)),
            'external_id' => Hasher::hash($event->user->externalId),
            'ip_address' => $event->user->ip,
            'user_agent' => $event->user->userAgent,
            'uuid' => $event->user->cookie(self::NAME, 'uuid'),
        ], fn ($v) => $v !== null && $v !== '');

        $payloadEvent = array_filter([
            'event_at' => $event->occurredAt->getTimestampMs(),
            'action_source' => 'WEBSITE',
            'event_source_url' => $event->sourceUrl,
            'type' => ['tracking_type' => $this->trackingType($event->type)],
            'click_id' => $event->user->clickId(self::NAME),
            'metadata' => $metadata,
            'user' => $user,
        ], fn ($v) => $v !== null && $v !== []);

        $testId = $this->config('test_id');

        return [
            'data' => array_filter([
                'test_id' => is_string($testId) && $testId !== '' ? $testId : null,
                'events' => [$payloadEvent],
            ], fn ($v) => $v !== null),
        ];
    }

    /**
     * Reddit canonical form: lowercase, dots and "+tag" removed from the local part.
     */
    public static function canonicalEmail(?string $email): ?string
    {
        if ($email === null) {
            return null;
        }

        $email = strtolower(trim($email));

        if (! str_contains($email, '@')) {
            return $email === '' ? null : $email;
        }

        [$local, $domain] = explode('@', $email, 2);
        $local = str_replace('.', '', explode('+', $local, 2)[0]);

        return $local.'@'.$domain;
    }

    protected function trackingType(EventType $type): string
    {
        return match ($type) {
            EventType::Purchase => 'PURCHASE',
            EventType::Lead => 'LEAD',
            EventType::SignUp => 'SIGN_UP',
            EventType::PageView => 'PAGE_VISIT',
            EventType::ViewContent => 'VIEW_CONTENT',
            EventType::AddToCart => 'ADD_TO_CART',
        };
    }
}
