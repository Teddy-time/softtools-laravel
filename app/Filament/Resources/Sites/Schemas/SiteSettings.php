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
    public const BOOLEAN = ['blog.enabled', 'affiliates.enabled', 'seo.indexable'];

    public const NUMERIC = ['payments.plan_prices.monthly', 'payments.plan_prices.yearly', 'payments.plan_prices.lifetime'];

    public const SECRET = ['payments.polar.access_token', 'payments.polar.webhook_secret'];

    public const TEXT = [
        'app.name', 'app.url', 'seo.site_name', 'mail.from.address', 'mail.from.name', 'seo.currency',
        'payments.polar.server', 'payments.polar.product_monthly', 'payments.polar.product_yearly', 'payments.polar.product_lifetime',
        'seo.default_description', 'seo.default_image', 'seo.default_image_alt', 'seo.publisher', 'seo.theme_color',
        'seo.logo', 'seo.locale', 'seo.google_site_verification', 'seo.bing_site_verification', 'navigation.tagline',
    ];

    /** Settings edited as lists (repeaters). Empty means "use the default". */
    public const ARRAY = ['navigation.header', 'navigation.footer', 'navigation.cta', 'seo.pages'];

    /**
     * @return list<string>
     */
    public static function fieldKeys(): array
    {
        return [...self::TEXT, ...self::BOOLEAN, ...self::NUMERIC, ...self::SECRET, ...self::ARRAY];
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

        foreach (self::ARRAY as $key) {
            Arr::set($settings, $key, self::arrayToForm($key, $config[$key] ?? null, array_key_exists($key, $config)));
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

            if (in_array($key, self::ARRAY, true)) {
                $value = self::arrayFromForm($key, $value);

                if ($value !== null) {
                    $config[$key] = $value;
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

    /**
     * A stored list setting as repeater state.
     */
    protected static function arrayToForm(string $key, mixed $value, bool $isSet): mixed
    {
        return match ($key) {
            'navigation.cta' => match (true) {
                ! $isSet => ['mode' => null],
                ! is_array($value) => ['mode' => 'hidden'],
                default => [
                    'mode' => 'custom',
                    'label' => $value['label'] ?? null,
                    'url' => $value['url'] ?? null,
                    'download' => filled($value['download'] ?? null),
                ],
            },
            'navigation.footer' => array_map(fn ($column) => [
                'title' => $column['title'] ?? null,
                'type' => ($column['source'] ?? null) === 'platforms' ? 'platforms' : 'links',
                'links' => array_values((array) ($column['links'] ?? [])),
            ], array_values(array_filter((array) $value, 'is_array'))),
            'seo.pages' => array_map(
                fn ($page, $route) => ['route' => (string) $route, ...Arr::only((array) $page, ['title', 'description', 'image'])],
                (array) $value,
                array_keys((array) $value),
            ),
            default => array_values(array_filter((array) $value, 'is_array')),
        };
    }

    /**
     * Repeater state as the value to store, or null for "use the default".
     */
    protected static function arrayFromForm(string $key, mixed $state): mixed
    {
        $state = (array) $state;

        return match ($key) {
            'navigation.header' => self::links($state) ?: null,
            'navigation.footer' => self::footerColumns($state) ?: null,
            'navigation.cta' => match ($state['mode'] ?? null) {
                'hidden' => false,
                'custom' => filled($state['label'] ?? null) && filled($state['url'] ?? null)
                    ? array_filter([
                        'label' => trim((string) $state['label']),
                        'url' => trim((string) $state['url']),
                        'download' => (bool) ($state['download'] ?? false) ?: null,
                    ], fn ($value) => $value !== null)
                    : null,
                default => null,
            },
            'seo.pages' => self::pages($state) ?: null,
            default => null,
        };
    }

    /**
     * @param  array<mixed>  $items
     * @return list<array<string, string>>
     */
    protected static function links(array $items): array
    {
        $links = [];

        foreach ($items as $item) {
            $label = trim((string) ($item['label'] ?? ''));
            $route = trim((string) ($item['route'] ?? ''));
            $url = trim((string) ($item['url'] ?? ''));

            if ($label === '' || ($route === '' && $url === '')) {
                continue;
            }

            $links[] = $route !== '' ? ['label' => $label, 'route' => $route] : ['label' => $label, 'url' => $url];
        }

        return $links;
    }

    /**
     * @param  array<mixed>  $items
     * @return list<array<string, mixed>>
     */
    protected static function footerColumns(array $items): array
    {
        $columns = [];

        foreach ($items as $item) {
            $title = trim((string) ($item['title'] ?? ''));

            if (($item['type'] ?? 'links') === 'platforms') {
                $columns[] = ['title' => $title, 'source' => 'platforms'];

                continue;
            }

            $links = self::links((array) ($item['links'] ?? []));

            if ($links !== []) {
                $columns[] = ['title' => $title, 'links' => $links];
            }
        }

        return $columns;
    }

    /**
     * @param  array<mixed>  $items
     * @return array<string, array<string, string>>
     */
    protected static function pages(array $items): array
    {
        $pages = [];

        foreach ($items as $item) {
            $route = trim((string) ($item['route'] ?? ''));
            $values = array_filter(
                array_map(fn ($value) => trim((string) $value), Arr::only((array) $item, ['title', 'description', 'image'])),
                fn (string $value) => $value !== '',
            );

            if ($route !== '' && $values !== []) {
                $pages[$route] = $values;
            }
        }

        return $pages;
    }
}
