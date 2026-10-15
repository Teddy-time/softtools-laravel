<?php

namespace App\Tenancy;

use App\Models\Site;
use Illuminate\Database\QueryException;
use Stancl\Tenancy\Database\Models\Domain;

/**
 * Finds sites and tells the rest of the app which site it is serving.
 */
class Sites
{
    public function multiSite(): bool
    {
        return (bool) config('sites.enabled', false);
    }

    public function defaultId(): string
    {
        return (string) config('sites.default', 'default');
    }

    /**
     * The site being served: the identified one, else the default site
     * (console commands, and anything that runs before identification).
     */
    public function currentId(): string
    {
        $tenancy = tenancy();

        return $tenancy->initialized ? (string) $tenancy->tenant->getTenantKey() : $this->defaultId();
    }

    public function current(): Site
    {
        $tenancy = tenancy();

        return $tenancy->initialized && $tenancy->tenant instanceof Site ? $tenancy->tenant : $this->default();
    }

    public function default(): Site
    {
        $attributes = ['name' => (string) config('app.name', 'Default')];

        try {
            return Site::query()->firstOrCreate(['id' => $this->defaultId()], $attributes);
        } catch (QueryException) {
            // No sites table yet (deployed before migrating): serve the .env settings.
            return (new Site)->forceFill(['id' => $this->defaultId(), ...$attributes]);
        }
    }

    /**
     * The site serving a request to this host. In single-site mode that is
     * always the default site.
     */
    public function forHost(string $host): ?Site
    {
        if (! $this->multiSite()) {
            return $this->default();
        }

        $domain = Domain::query()->where('domain', strtolower($host))->first();

        /** @var ?Site */
        return $domain?->tenant;
    }

    /**
     * Serve as this site until told otherwise.
     */
    public function use(Site|string $site): void
    {
        tenancy()->initialize($site instanceof Site ? $site : Site::query()->findOrFail($site));
    }

    /**
     * Run a callback as another site, then switch back.
     */
    public function runAs(Site|string $site, callable $callback): mixed
    {
        $tenancy = tenancy();
        $previous = $tenancy->initialized ? $tenancy->tenant : null;

        $this->use($site);

        try {
            return $callback();
        } finally {
            $previous ? $tenancy->initialize($previous) : $tenancy->end();
        }
    }
}
