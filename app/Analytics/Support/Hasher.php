<?php

namespace App\Analytics\Support;

/**
 * Normalizes and SHA-256 hashes personal data the way ad platforms expect
 * (trimmed, lowercased). Already-hashed values pass through unchanged.
 */
class Hasher
{
    public static function hash(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $normalized = strtolower(trim($value));

        if ($normalized === '') {
            return null;
        }

        if (preg_match('/^[a-f0-9]{64}$/', $normalized) === 1) {
            return $normalized;
        }

        return hash('sha256', $normalized);
    }
}
