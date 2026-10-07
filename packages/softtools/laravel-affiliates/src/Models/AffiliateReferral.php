<?php

namespace SoftTools\Affiliates\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use SoftTools\Affiliates\Enums\CommissionModel;
use SoftTools\Affiliates\Enums\CommissionType;

/**
 * A customer referred by an affiliate, with the affiliate's deal as it was
 * at the customer's first payment.
 *
 * @property int $rate_bp
 * @property CommissionModel $model
 * @property ?int $recurring_months
 * @property CarbonInterface $first_paid_at
 */
class AffiliateReferral extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'model' => CommissionModel::class,
            'rate_bp' => 'integer',
            'recurring_months' => 'integer',
            'first_paid_at' => 'immutable_datetime',
        ];
    }

    public function affiliate(): BelongsTo
    {
        return $this->belongsTo(Affiliate::class);
    }

    public function commissions(): HasMany
    {
        return $this->hasMany(AffiliateCommission::class, 'referral_id');
    }

    /**
     * Whether a payment made at $paidAt earns commission under this deal.
     */
    public function earnsOn(CarbonInterface $paidAt): bool
    {
        return match ($this->model) {
            CommissionModel::FirstPayment => ! $this->commissions()->where('type', CommissionType::Sale)->exists(),
            CommissionModel::RecurringMonths => $paidAt->lt($this->first_paid_at->addMonths(max(0, (int) $this->recurring_months))),
            CommissionModel::RecurringLifetime => true,
        };
    }
}
