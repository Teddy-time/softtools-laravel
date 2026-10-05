<?php

namespace App\Analytics\Providers;

use App\Analytics\Contracts\ConversionTracker;

/**
 * Config plumbing shared by every driver. Subclasses implement send() and
 * declare which config keys each side needs.
 */
abstract class AbstractTracker implements ConversionTracker
{
    /**
     * @param  array<string, mixed>  $config  analytics.platforms.{name}
     */
    public function __construct(
        protected string $name,
        protected array $config,
    ) {}

    /**
     * @return list<string>
     */
    abstract protected function clientRequiredKeys(): array;

    /**
     * @return list<string>
     */
    abstract protected function serverRequiredKeys(): array;

    public function name(): string
    {
        return $this->name;
    }

    public function isEnabled(): bool
    {
        return (bool) ($this->config['enabled'] ?? false)
            && ($this->supportsClientSide() || $this->supportsServerSide());
    }

    public function supportsClientSide(): bool
    {
        return (bool) ($this->config['enabled'] ?? false)
            && (bool) ($this->config['client_side'] ?? false)
            && $this->clientView() !== null
            && $this->hasKeys($this->clientRequiredKeys());
    }

    public function supportsServerSide(): bool
    {
        return (bool) ($this->config['enabled'] ?? false)
            && (bool) ($this->config['server_side'] ?? false)
            && $this->hasKeys($this->serverRequiredKeys());
    }

    public function clientView(): ?string
    {
        $view = $this->config['view'] ?? null;

        return is_string($view) && $view !== '' ? $view : null;
    }

    public function clickIdParam(): ?string
    {
        $param = $this->config['click_id_param'] ?? null;

        return is_string($param) && $param !== '' ? $param : null;
    }

    public function cookieNames(): array
    {
        $cookies = $this->config['cookies'] ?? [];

        return is_array($cookies) ? array_filter($cookies, 'is_string') : [];
    }

    protected function config(string $key, mixed $default = null): mixed
    {
        return $this->config[$key] ?? $default;
    }

    /**
     * @param  list<string>  $keys
     */
    protected function hasKeys(array $keys): bool
    {
        foreach ($keys as $key) {
            $value = $this->config[$key] ?? null;

            if (! is_string($value) || trim($value) === '') {
                return false;
            }
        }

        return true;
    }
}
