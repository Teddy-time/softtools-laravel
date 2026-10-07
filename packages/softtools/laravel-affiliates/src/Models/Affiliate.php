<?php

namespace SoftTools\Affiliates\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use SoftTools\Affiliates\Database\Factories\AffiliateFactory;
use SoftTools\Affiliates\Enums\AffiliateStatus;
use SoftTools\Affiliates\Enums\CommissionModel;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $code
 * @property AffiliateStatus $status
 * @property int $rate_bp
 * @property CommissionModel $model
 * @property ?int $recurring_months
 */
class Affiliate extends Authenticatable
{
    /** @use HasFactory<AffiliateFactory> */
    use HasFactory, Notifiable;

    public const CODE_PATTERN = '/^[a-z0-9][a-z0-9_-]{1,63}$/';

    protected $guarded = ['id'];

    protected $hidden = ['password', 'remember_token'];

    protected $attributes = [
        'status' => 'pending',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'approved_at' => 'datetime',
            'password' => 'hashed',
            'status' => AffiliateStatus::class,
            'model' => CommissionModel::class,
            'rate_bp' => 'integer',
            'recurring_months' => 'integer',
            'payout_details' => 'encrypted',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Affiliate $affiliate) {
            $affiliate->code ??= static::generateCode();
            $affiliate->rate_bp ??= (int) config('affiliates.defaults.rate_bp');
            $affiliate->model ??= CommissionModel::from((string) config('affiliates.defaults.model'));

            if ($affiliate->model === CommissionModel::RecurringMonths) {
                $affiliate->recurring_months ??= (int) config('affiliates.defaults.recurring_months');
            }
        });
    }

    protected static function newFactory(): AffiliateFactory
    {
        return AffiliateFactory::new();
    }

    public static function normalizeCode(string $code): string
    {
        return strtolower(trim($code));
    }

    public static function isValidCode(string $code): bool
    {
        return preg_match(self::CODE_PATTERN, $code) === 1;
    }

    public static function generateCode(): string
    {
        do {
            $code = strtolower(Str::random(8));
        } while (static::query()->where('code', $code)->exists());

        return $code;
    }

    protected function code(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value) => $value === null ? null : static::normalizeCode($value),
        );
    }

    protected function email(): Attribute
    {
        return Attribute::make(
            set: fn (string $value) => strtolower(trim($value)),
        );
    }

    public function isApproved(): bool
    {
        return $this->status === AffiliateStatus::Approved;
    }

    public function referralUrl(?string $base = null): string
    {
        $base = rtrim($base ?? (string) config('app.url'), '/');

        return $base.'/?'.config('affiliates.query_parameter', 'ref').'='.$this->code;
    }

    public function clicks(): HasMany
    {
        return $this->hasMany(AffiliateClick::class);
    }

    public function referrals(): HasMany
    {
        return $this->hasMany(AffiliateReferral::class);
    }

    public function commissions(): HasMany
    {
        return $this->hasMany(AffiliateCommission::class);
    }
}
