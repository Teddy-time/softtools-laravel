<?php

namespace App\Console\Commands;

use App\Models\Site;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Stancl\Tenancy\Database\Models\Domain;

class CreateSiteCommand extends Command
{
    protected $signature = 'site:create
        {id : Short lowercase id, e.g. brandb (used in storage paths and theme folders)}
        {domain : The domain the site is served on, e.g. brandb.com}
        {--name= : Brand name (defaults to the id)}
        {--theme= : Folder under resources/views/sites/ with this site\'s own views}';

    protected $description = 'Add a site (brand) served from its own domain';

    public function handle(): int
    {
        $id = strtolower(trim((string) $this->argument('id')));
        $domain = strtolower(trim((string) $this->argument('domain')));

        if (! preg_match('/^[a-z0-9][a-z0-9_-]{0,63}$/', $id)) {
            $this->error('Use lowercase letters, digits, dashes and underscores for the id.');

            return self::FAILURE;
        }

        if (Site::query()->whereKey($id)->exists()) {
            $this->error("Site [{$id}] already exists.");

            return self::FAILURE;
        }

        if (Domain::query()->where('domain', $domain)->exists()) {
            $this->error("Domain [{$domain}] already belongs to a site.");

            return self::FAILURE;
        }

        $name = (string) ($this->option('name') ?: $id);

        DB::transaction(function () use ($id, $domain, $name) {
            $site = new Site(['id' => $id, 'name' => $name, 'theme' => $this->option('theme') ?: null]);
            $site->setConfigValue('app.name', $name);
            $site->setConfigValue('app.url', 'https://'.$domain);
            $site->save();

            $site->createDomain($domain);
        });

        $this->info("Created site [{$id}] on {$domain}.");

        if (! config('sites.enabled')) {
            $this->warn('Multi-site mode is off: set TENANCY_ENABLED=true to serve it.');
        }

        $this->line("Set its own settings with: php artisan site:config {$id} <key> <value>");

        return self::SUCCESS;
    }
}
