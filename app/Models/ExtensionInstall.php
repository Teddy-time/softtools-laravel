<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSite;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ExtensionInstall extends Model
{
    use BelongsToSite;

    protected $fillable = [
        'site_id',
        'device_id',
        'install_version',
        'current_version',
        'previous_version',
        'uninstall_version',
        'uninstall_reasons',
        'uninstall_feedback',
        'installed_at',
        'last_seen_at',
        'uninstalled_at',
    ];

    protected function casts(): array
    {
        return [
            'uninstall_reasons' => 'array',
            'installed_at' => 'datetime',
            'last_seen_at' => 'datetime',
            'uninstalled_at' => 'datetime',
        ];
    }

    public function scopeLifetime(Builder $query): Builder
    {
        return $query->whereNotNull('installed_at');
    }

    public function scopeActiveWithinDays(Builder $query, int $days): Builder
    {
        return $query
            ->where('last_seen_at', '>=', now()->subDays($days))
            ->where(function (Builder $q) {
                $q->whereNull('uninstalled_at')
                    ->orWhereColumn('last_seen_at', '>', 'uninstalled_at');
            });
    }

    public function scopeUninstalled(Builder $query): Builder
    {
        return $query->whereNotNull('uninstalled_at');
    }
}
