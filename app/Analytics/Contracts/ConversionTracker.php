<?php

namespace App\Analytics\Contracts;

use App\Analytics\DTOs\ConversionEvent;

interface ConversionTracker
{
    /** Config key under analytics.platforms (e.g. "reddit"). */
    public function name(): string;

    /** Enabled and has the credentials it needs for at least one side. */
    public function isEnabled(): bool;

    public function supportsClientSide(): bool;

    public function supportsServerSide(): bool;

    /**
     * Send one event to the platform's server-side API.
     *
     * @throws \Throwable on transport or API errors (the job logs and retries)
     */
    public function send(ConversionEvent $event): void;

    /** Blade view that loads the pixel and registers a SoftTrack adapter. */
    public function clientView(): ?string;

    /**
     * Public values passed to the pixel view. Never include API secrets.
     *
     * @return array<string, mixed>
     */
    public function clientConfig(): array;

    /** URL query parameter carrying the platform's ad click id (e.g. rdt_cid). */
    public function clickIdParam(): ?string;

    /**
     * First-party cookies set by the platform's pixel, keyed by logical name.
     *
     * @return array<string, string>
     */
    public function cookieNames(): array;
}
