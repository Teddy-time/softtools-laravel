<?php

namespace App\Models;

use App\Models\Concerns\BelongsToSite;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class License extends Model
{
    use BelongsToSite;

    public const STATUS_ACTIVE = 'active';

    public const STATUS_REVOKED = 'revoked';

    public const PLAN_MONTHLY = 'monthly';

    public const PLAN_YEARLY = 'yearly';

    public const PLAN_LIFETIME = 'lifetime';

    protected $fillable = [
        'user_id',
        'key',
        'status',
        'plan',
        'max_activations',
        'provider',
        'provider_subscription_id',
        'provider_transaction_id',
        'expires_at',
        'emailed_at',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'emailed_at' => 'datetime',
            'max_activations' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function activations(): HasMany
    {
        return $this->hasMany(LicenseActivation::class);
    }

    public function isActive(): bool
    {
        if ($this->status !== self::STATUS_ACTIVE) {
            return false;
        }

        if ($this->expires_at === null) {
            return true;
        }

        return $this->expires_at->isFuture();
    }

    public function activationsUsed(): int
    {
        return $this->activations()->count();
    }
}
