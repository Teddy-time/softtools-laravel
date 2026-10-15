<?php

namespace App\Console\Commands;

use App\Models\Site;
use Illuminate\Console\Command;
use Stancl\Tenancy\Database\Models\Domain;

class SiteDomainCommand extends Command
{
    protected $signature = 'site:domain
        {site : Site id}
        {domain : Domain, e.g. www.brandb.com}
        {--remove : Remove the domain instead of adding it}';

    protected $description = 'Add or remove a domain of a site';

    public function handle(): int
    {
        $site = Site::query()->find((string) $this->argument('site'));
        $domain = strtolower(trim((string) $this->argument('domain')));

        if (! $site) {
            $this->error('No such site.');

            return self::FAILURE;
        }

        $existing = Domain::query()->where('domain', $domain)->first();

        if ($this->option('remove')) {
            if ($existing?->tenant_id !== $site->getKey()) {
                $this->error("{$domain} is not a domain of [{$site->getKey()}].");

                return self::FAILURE;
            }

            $existing->delete();
            $this->info("Removed {$domain} from [{$site->getKey()}].");

            return self::SUCCESS;
        }

        if ($existing) {
            $this->error("{$domain} already belongs to [{$existing->tenant_id}].");

            return self::FAILURE;
        }

        $site->createDomain($domain);
        $this->info("Added {$domain} to [{$site->getKey()}].");

        return self::SUCCESS;
    }
}
