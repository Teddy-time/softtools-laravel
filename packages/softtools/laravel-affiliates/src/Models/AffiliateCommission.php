<?php

namespace SoftTools\Affiliates\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use SoftTools\Affiliates\Enums\CommissionStatus;
use SoftTools\Affiliates\Enums\CommissionType;

/**
 * @property int $id
 * @property int $affiliate_id
 * @property CommissionType $type
 * @property CommissionStatus $status
 * @property int $sale_amount
 * @property int $refunded_amount
 * @property int $rate_bp
 * @property int $commission_amount
 * @property string $currency
 */
class AffiliateCommission extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'type' => CommissionType::class,
            'status' => CommissionStatus::class,
            'sale_amount' => 'integer',
            'refunded_amount' => 'integer',
            'rate_bp' => 'integer',
            'commission_amount' => 'integer',
            'occurred_at' => 'immutable_datetime',
            'available_at' => 'immutable_datetime',
            'approved_at' => 'immutable_datetime',
            'reversed_at' => 'immutable_datetime',
            'paid_at' => 'immutable_datetime',
        ];
    }

    /**
     * Commission for an amount at a rate, rounded half up to the minor unit.
     */
    public static function calculate(int $amount, int $rateBp): int
    {
        if ($amount <= 0 || $rateBp <= 0) {
            return 0;
        }

        return intdiv($amount * $rateBp + 5000, 10000);
    }

    public function affiliate(): BelongsTo
    {
        return $this->belongsTo(Affiliate::class);
    }

    public function referral(): BelongsTo
    {
        return $this->belongsTo(AffiliateReferral::class, 'referral_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function payout(): BelongsTo
    {
        return $this->belongsTo(AffiliatePayout::class, 'payout_id');
    }

    public function adjustments(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    /**
     * @param  Builder<self>  $query
     */
    public function scopeOwed(Builder $query): void
    {
        $query->where('status', CommissionStatus::Approved)->whereNull('payout_id');
    }
}
