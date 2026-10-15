<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSite;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Browser context captured when a checkout starts, so server-side conversion
 * events sent from webhooks can be matched to the ad click.
 */
class ConversionAttribution extends Model
{
    use BelongsToSite;

    protected $fillable = [
        'provider',
        'checkout_id',
        'user_id',
        'ip',
        'user_agent',
        'click_ids',
        'cookies',
        'landing_url',
        'consent',
        'server_tracked_at',
    ];

    protected function casts(): array
    {
        return [
            'click_ids' => 'array',
            'cookies' => 'array',
            'consent' => 'boolean',
            'server_tracked_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Atomically mark this checkout as sent. Returns false when another
     * request (e.g. a webhook retry) already claimed it.
     */
    public function claimServerTracking(): bool
    {
        $claimed = static::query()
            ->whereKey($this->getKey())
            ->whereNull('server_tracked_at')
            ->update(['server_tracked_at' => now()]) === 1;

        if ($claimed) {
            $this->refresh();
        }

        return $claimed;
    }
}
