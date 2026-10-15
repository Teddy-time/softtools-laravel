<?php

namespace App\Console\Commands;

use App\Models\Site;
use Illuminate\Console\Command;

class ListSitesCommand extends Command
{
    protected $signature = 'site:list';

    protected $description = 'List the sites (brands) and their domains';

    public function handle(): int
    {
        $this->line('Multi-site mode: '.(config('sites.enabled') ? 'on' : 'off (every request is the default site)'));

        $this->table(
            ['Id', 'Name', 'Domains', 'Theme', 'Overrides'],
            Site::query()->with('domains')->orderBy('id')->get()->map(fn (Site $site) => [
                $site->getKey().($site->isDefault() ? ' (default)' : ''),
                $site->name,
                $site->domains->pluck('domain')->implode(', '),
                $site->theme ?? '',
                count($site->configOverrides()),
            ])->all(),
        );

        return self::SUCCESS;
    }
}
