<?php

namespace App\Analytics\DTOs;

/**
 * Raw (unhashed) customer context. Drivers hash what their platform requires
 * via App\Analytics\Support\Hasher.
 */
class UserData
{
    /**
     * @param  array<string, string>  $clickIds  platform => click id
     * @param  array<string, array<string, string>>  $cookies  platform => [key => value]
     */
    public function __construct(
        public readonly ?string $email = null,
        public readonly ?string $externalId = null,
        public readonly ?string $ip = null,
        public readonly ?string $userAgent = null,
        public readonly array $clickIds = [],
        public readonly array $cookies = [],
    ) {}

    public function clickId(string $platform): ?string
    {
        $value = $this->clickIds[$platform] ?? null;

        return is_string($value) && $value !== '' ? $value : null;
    }

    public function cookie(string $platform, string $key): ?string
    {
        $value = $this->cookies[$platform][$key] ?? null;

        return is_string($value) && $value !== '' ? $value : null;
    }
}
