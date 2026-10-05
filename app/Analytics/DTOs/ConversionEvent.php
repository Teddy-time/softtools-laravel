<?php

namespace App\Analytics\DTOs;

use App\Analytics\Enums\EventType;
use Carbon\CarbonImmutable;

class ConversionEvent
{
    /**
     * @param  string  $eventId  Shared with the client pixel for deduplication.
     * @param  list<string>  $contentIds
     */
    public function __construct(
        public readonly string $eventId,
        public readonly EventType $type,
        public readonly CarbonImmutable $occurredAt,
        public readonly UserData $user,
        public readonly ?float $value = null,
        public readonly ?string $currency = null,
        public readonly array $contentIds = [],
        public readonly ?string $sourceUrl = null,
    ) {}
}
