<?php

namespace App\Filament\Resources\Sites\Schemas;

use App\Models\Site;
use Illuminate\Support\Arr;

/**
 * Maps a site's config overrides (flat dot keys) to the admin form and back.
 * Common settings get their own fields; everything else is edited as
 * key/value pairs. A blank field means "use the .env value".
 */
class SiteSettings
{
    public const BOOLEAN = ['blog.enabled', 'affiliates.enabled'];

    public const NUMERIC = ['payments.plan_prices.monthly', 'payments.plan_prices.yearly', 'payments.plan_prices.lifetime'];

    public const SECRET = ['payments.polar.access_token', 'payments.polar.webhook_secret'];

    public const TEXT = [
        'app.name', 'app.url', 'seo.site_name', 'mail.from.address', 'mail.from.name', 'seo.currency',
        'payments.polar.server', 'payments.polar.product_monthly', 'payments.polar.product_yearly', 'payments.polar.product_lifetime',
    ];

    /**
     * @return list<string>
     */
    public static function fieldKeys(): array
    {
        return [...self::TEXT, ...self::BOOLEAN, ...self::NUMERIC, ...self::SECRET];
    }

    /**
     * Form state for a site: common settings under "settings" (nested by dot
     * path), the rest as strings under "other_settings". Secrets are never sent
     * to the browser.
     *
     * @return array{settings: array<string, mixed>, other_settings: array<string, string>}
     */
    public static function formState(Site $site): array
    {
        $config = $site->configOverrides();
        $settings = [];

        foreach ([...self::TEXT, ...self::NUMERIC] as $key) {
            if (array_key_exists($key, $config)) {
                Arr::set($settings, $key, $config[$key]);
            }
        }

        foreach (self::BOOLEAN as $key) {
            if (array_key_exists($key, $config)) {
                Arr::set($settings, $key, $config[$key] ? '1' : '0');
            }
        }

        $other = Arr::except($config, self::fieldKeys());

        return [
            'settings' => $settings,
            'other_settings' => array_map(Site::configValueToText(...), $other),
        ];
    }

    /**
     * Record data without the form-only settings fields.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function withoutFormState(array $data): array
    {
        return Arr::except($data, ['settings', 'other_settings', 'clear_secrets']);
    }

    /**
     * The config overrides to store, from submitted form data.
     *
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $current
     * @return ?array<string, mixed>
     */
    public static function toConfig(array $data, array $current = []): ?array
    {
        $settings = (array) ($data['settings'] ?? []);
        $clear = (array) ($data['clear_secrets'] ?? []);
        $config = Arr::only($current, self::SECRET);

        foreach (self::fieldKeys() as $key) {
            $value = Arr::get($settings, $key);

            if (in_array($key, self::SECRET, true)) {
                if (filled($value)) {
                    $config[$key] = trim((string) $value);
                } elseif (in_array($key, $clear, true)) {
                    unset($config[$key]);
                }

                continue;
            }

            if (blank($value)) {
                continue;
            }

            $config[$key] = match (true) {
                in_array($key, self::BOOLEAN, true) => (bool) (int) $value,
                in_array($key, self::NUMERIC, true) => (string) $value + 0,
                default => trim((string) $value),
            };
        }

        foreach ((array) ($data['other_settings'] ?? []) as $key => $value) {
            $key = trim((string) $key);

            if ($key !== '' && ! in_array($key, self::fieldKeys(), true)) {
                $config[$key] = Site::configValueFromText((string) $value);
            }
        }

        return $config ?: null;
    }
}
