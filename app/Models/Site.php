<?php

namespace App\Models;

use Stancl\Tenancy\Database\Concerns\HasDomains;
use Stancl\Tenancy\Database\Models\Tenant;

/**
 * One brand served by this install. In single-site mode there is only the
 * default site.
 *
 * @property string $id
 * @property string $name
 * @property ?string $theme
 * @property ?array<string, mixed> $config Config overrides keyed by dot path.
 */
class Site extends Tenant
{
    use HasDomains;

    public const ID_PATTERN = '/^[a-z0-9][a-z0-9_-]{0,63}$/';

    protected $table = 'sites';

    protected $keyType = 'string';

    public $incrementing = false;

    protected function casts(): array
    {
        return [
            'config' => 'encrypted:array',
        ];
    }

    public static function getCustomColumns(): array
    {
        return ['id', 'name', 'theme', 'config', 'created_at', 'updated_at'];
    }

    public function getIncrementing()
    {
        return false;
    }

    public function shouldGenerateId(): bool
    {
        return false;
    }

    public function getKeyType()
    {
        return 'string';
    }

    public function isDefault(): bool
    {
        return $this->getKey() === (string) config('sites.default', 'default');
    }

    /**
     * @return array<string, mixed>
     */
    public function configOverrides(): array
    {
        return (array) ($this->config ?? []);
    }

    public function setConfigValue(string $key, mixed $value): void
    {
        $this->config = [...$this->configOverrides(), $key => $value];
    }

    public function unsetConfigValue(string $key): void
    {
        $config = $this->configOverrides();
        unset($config[$key]);

        $this->config = $config ?: null;
    }

    /**
     * A config value typed as text (admin form, command line): true, false,
     * null, numbers and JSON arrays are converted.
     */
    public static function configValueFromText(string $value): mixed
    {
        $trimmed = trim($value);

        if (str_starts_with($trimmed, '[') || str_starts_with($trimmed, '{')) {
            $decoded = json_decode($trimmed, true);

            if (is_array($decoded)) {
                return $decoded;
            }
        }

        return match (strtolower($trimmed)) {
            'true' => true,
            'false' => false,
            'null' => null,
            default => is_numeric($trimmed) ? $trimmed + 0 : $value,
        };
    }

    public static function configValueToText(mixed $value): string
    {
        return match (true) {
            is_bool($value) => $value ? 'true' : 'false',
            $value === null => 'null',
            is_array($value) => (string) json_encode($value, JSON_UNESCAPED_SLASHES),
            default => (string) $value,
        };
    }
}
