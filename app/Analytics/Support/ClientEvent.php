<?php

namespace App\Analytics\Support;

use App\Analytics\AnalyticsManager;
use App\Analytics\Enums\EventType;
use Illuminate\Support\Js;

/**
 * Renders a SoftTrack.track(...) call for the @track Blade directive.
 */
class ClientEvent
{
    /**
     * @param  array<string, mixed>  $payload  eventId, value, currency, ...
     */
    public static function script(EventType|string $type, array $payload = []): string
    {
        if (app(AnalyticsManager::class)->clientTrackers() === []) {
            return '';
        }

        $type = $type instanceof EventType ? $type->value : $type;

        return '<script>window.SoftTrack && window.SoftTrack.track('
            .Js::from($type).', '.Js::from((object) $payload).');</script>';
    }
}
