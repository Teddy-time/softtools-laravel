<?php

namespace App\Analytics;

use App\Analytics\Contracts\ConversionTracker;
use App\Analytics\DTOs\ConversionEvent;
use App\Analytics\DTOs\UserData;
use App\Analytics\Enums\EventType;
use App\Jobs\SendConversionEvent;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Container\Container;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;

/**
 * Resolves tracking drivers from config/analytics.php and fans events out to
 * every enabled platform. Drivers are rebuilt per call so config changes
 * (tests, runtime overrides) are always respected.
 */
class AnalyticsManager
{
    public function __construct(
        protected Container $container,
    ) {}

    public function isEnabled(): bool
    {
        return (bool) config('analytics.enabled', true);
    }

    /**
     * Every configured driver, enabled or not.
     *
     * @return array<string, ConversionTracker>
     */
    public function all(): array
    {
        $trackers = [];

        foreach ((array) config('analytics.platforms', []) as $name => $config) {
            if (! is_string($name) || ! is_array($config)) {
                continue;
            }

            $tracker = $this->resolve($name, $config);

            if ($tracker) {
                $trackers[$name] = $tracker;
            }
        }

        return $trackers;
    }

    /**
     * @return array<string, ConversionTracker>
     */
    public function drivers(): array
    {
        if (! $this->isEnabled()) {
            return [];
        }

        return array_filter($this->all(), fn (ConversionTracker $t) => $t->isEnabled());
    }

    public function driver(string $name): ?ConversionTracker
    {
        return $this->drivers()[$name] ?? null;
    }

    /**
     * @return array<string, ConversionTracker>
     */
    public function clientTrackers(): array
    {
        return array_filter($this->drivers(), fn (ConversionTracker $t) => $t->supportsClientSide());
    }

    /**
     * @return array<string, ConversionTracker>
     */
    public function serverTrackers(): array
    {
        return array_filter($this->drivers(), fn (ConversionTracker $t) => $t->supportsServerSide());
    }

    /**
     * Click id URL parameter per enabled platform.
     *
     * @return array<string, string> platform => query param
     */
    public function clickIdParams(): array
    {
        $params = [];

        foreach ($this->drivers() as $name => $tracker) {
            if ($param = $tracker->clickIdParam()) {
                $params[$name] = $param;
            }
        }

        return $params;
    }

    /**
     * Pixel cookie names for every configured platform (enabled or not), so
     * they can be excluded from Laravel's cookie encryption.
     *
     * @return list<string>
     */
    public function allCookieNames(): array
    {
        $names = [];

        foreach ($this->all() as $tracker) {
            array_push($names, ...array_values($tracker->cookieNames()));
        }

        return array_values(array_unique($names));
    }

    /**
     * Queue one server-side send per enabled platform.
     */
    public function dispatch(ConversionEvent $event): void
    {
        foreach ($this->serverTrackers() as $name => $tracker) {
            $job = new SendConversionEvent($name, $event);
            $connection = config('analytics.queue');

            if (is_string($connection) && $connection !== '') {
                dispatch($job->onConnection($connection));
            } elseif (config('queue.default') === 'sync') {
                dispatch($job)->afterResponse();
            } else {
                dispatch($job);
            }
        }
    }

    /**
     * @param  list<string>  $contentIds
     */
    public function purchase(
        string $eventId,
        UserData $user,
        ?float $value = null,
        ?string $currency = null,
        array $contentIds = [],
        ?string $sourceUrl = null,
    ): void {
        $this->track(EventType::Purchase, $eventId, $user, $value, $currency, $contentIds, $sourceUrl);
    }

    public function lead(string $eventId, UserData $user, ?float $value = null, ?string $currency = null, ?string $sourceUrl = null): void
    {
        $this->track(EventType::Lead, $eventId, $user, $value, $currency, [], $sourceUrl);
    }

    public function signUp(string $eventId, UserData $user, ?string $sourceUrl = null): void
    {
        $this->track(EventType::SignUp, $eventId, $user, null, null, [], $sourceUrl);
    }

    public function pageView(string $eventId, UserData $user, ?string $sourceUrl = null): void
    {
        $this->track(EventType::PageView, $eventId, $user, null, null, [], $sourceUrl);
    }

    /**
     * @param  list<string>  $contentIds
     */
    public function track(
        EventType $type,
        string $eventId,
        UserData $user,
        ?float $value = null,
        ?string $currency = null,
        array $contentIds = [],
        ?string $sourceUrl = null,
    ): void {
        $this->dispatch(new ConversionEvent(
            eventId: $eventId,
            type: $type,
            occurredAt: CarbonImmutable::now('UTC'),
            user: $user,
            value: $value,
            currency: $currency,
            contentIds: $contentIds,
            sourceUrl: $sourceUrl,
        ));
    }

    /**
     * @param  array<string, mixed>  $config
     */
    protected function resolve(string $name, array $config): ?ConversionTracker
    {
        $driver = $config['driver'] ?? null;

        if (! is_string($driver) || ! class_exists($driver)) {
            Log::channel('analytics')->warning('Analytics driver class missing', ['platform' => $name]);

            return null;
        }

        $tracker = $this->container->make($driver, ['name' => $name, 'config' => $config]);

        if (! $tracker instanceof ConversionTracker) {
            throw new InvalidArgumentException("Analytics driver [{$driver}] must implement ConversionTracker.");
        }

        return $tracker;
    }
}
