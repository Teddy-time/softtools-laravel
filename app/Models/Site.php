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
}
