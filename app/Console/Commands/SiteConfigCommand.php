<?php

namespace App\Console\Commands;

use App\Models\Site;
use Illuminate\Console\Command;

class SiteConfigCommand extends Command
{
    protected $signature = 'site:config
        {site : Site id}
        {key? : Config key, e.g. payments.polar.product_monthly}
        {value? : New value (true/false/null and numbers are converted; use --json for arrays)}
        {--unset : Remove the override so the .env value applies again}
        {--json : Parse the value as JSON}';

    protected $description = 'Show or change the config a site overrides';

    public function handle(): int
    {
        $site = Site::query()->find((string) $this->argument('site'));

        if (! $site) {
            $this->error('No such site.');

            return self::FAILURE;
        }

        $key = $this->argument('key');

        if ($key === null) {
            $rows = collect($site->configOverrides())
                ->map(fn ($value, $key) => [$key, $this->mask($key, $value)])
                ->values()
                ->all();

            $rows ? $this->table(['Key', 'Value'], $rows) : $this->line('No overrides: this site uses the .env settings.');

            return self::SUCCESS;
        }

        if ($this->option('unset')) {
            $site->unsetConfigValue($key);
            $site->save();
            $this->info("Removed {$key}.");

            return self::SUCCESS;
        }

        $value = $this->argument('value');

        if ($value === null) {
            $this->line($this->mask($key, $site->configOverrides()[$key] ?? null));

            return self::SUCCESS;
        }

        $parsed = $this->option('json') ? json_decode($value, true, flags: JSON_THROW_ON_ERROR) : $this->cast($value);

        $site->setConfigValue($key, $parsed);
        $site->save();
        $this->info("Set {$key} for [{$site->getKey()}].");

        return self::SUCCESS;
    }

    protected function cast(string $value): mixed
    {
        return match (strtolower($value)) {
            'true' => true,
            'false' => false,
            'null' => null,
            default => is_numeric($value) ? $value + 0 : $value,
        };
    }

    protected function mask(string $key, mixed $value): string
    {
        $text = is_scalar($value) || $value === null ? var_export($value, true) : (string) json_encode($value);

        return preg_match('/token|secret|password|key$/i', $key) && is_string($value) && strlen($value) > 8
            ? substr($value, 0, 4).str_repeat('*', 8)
            : $text;
    }
}
