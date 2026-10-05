<?php

namespace App\Jobs;

use App\Analytics\AnalyticsManager;
use App\Analytics\DTOs\ConversionEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Jobs\SyncJob;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Sends one conversion event to one platform. Failures are logged and never
 * bubble up to the request that dispatched the event (e.g. a payment webhook).
 */
class SendConversionEvent implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    /** @var list<int> */
    public array $backoff = [30, 120];

    public function __construct(
        public readonly string $platform,
        public readonly ConversionEvent $event,
    ) {}

    public function handle(AnalyticsManager $analytics): void
    {
        $tracker = $analytics->driver($this->platform);

        if (! $tracker || ! $tracker->supportsServerSide()) {
            return;
        }

        $context = [
            'platform' => $this->platform,
            'type' => $this->event->type->value,
            'event_id' => $this->event->eventId,
        ];

        try {
            $tracker->send($this->event);
            Log::channel('analytics')->info('Conversion sent', $context);
        } catch (Throwable $e) {
            Log::channel('analytics')->warning('Conversion send failed', $context + [
                'attempt' => $this->attempts(),
                'message' => $e->getMessage(),
            ]);

            if ($this->job && ! $this->job instanceof SyncJob && $this->attempts() < $this->tries) {
                $this->release($this->backoff[$this->attempts() - 1] ?? 120);
            }
        }
    }
}
