<?php

namespace SoftTools\Affiliates\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Auth\MustVerifyEmail;
use Illuminate\Contracts\Auth\MustVerifyEmail as MustVerifyEmailContract;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use SoftTools\Affiliates\Database\Factories\AffiliateFactory;
use SoftTools\Affiliates\Enums\AffiliateStatus;
use SoftTools\Affiliates\Enums\CommissionModel;
use SoftTools\Affiliates\Enums\CommissionStatus;
use SoftTools\Affiliates\Events\AffiliateApproved;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $code
 * @property AffiliateStatus $status
 * @property ?string $website
 * @property ?array<string, string> $social_links
 * @property ?string $audience_size
 * @property ?string $promotion_plan
 * @property int $rate_bp
 * @property CommissionModel $model
 * @property ?int $recurring_months
 */
class Affiliate extends Authenticatable implements FilamentUser, MustVerifyEmailContract
{
    /** @use HasFactory<AffiliateFactory> */
    use HasFactory, LogsActivity, MustVerifyEmail, Notifiable;

    public const CODE_PATTERN = '/^[a-z0-9][a-z0-9_-]{1,63}$/';

    public const AUDIENCE_SIZE_OPTIONS = [
        '< 1k' => '< 1k',
        '1k-10k' => '1k-10k',
        '10k-50k' => '10k-50k',
        '50k+' => '50k+',
    ];

    /**
     * Platform key => [label, placeholder] for optional social profile URLs.
     *
     * @var array<string, array{0: string, 1: string}>
     */
    public const SOCIAL_LINK_PLATFORMS = [
        'youtube' => ['YouTube', 'https://youtube.com/@...'],
        'x' => ['X', 'https://x.com/...'],
        'facebook' => ['Facebook', 'https://facebook.com/...'],
        'instagram' => ['Instagram', 'https://instagram.com/...'],
        'linkedin' => ['LinkedIn', 'https://linkedin.com/in/...'],
        'tiktok' => ['TikTok', 'https://tiktok.com/@...'],
    ];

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
            'terms_accepted_at' => 'datetime',
            'password' => 'hashed',
            'status' => AffiliateStatus::class,
            'model' => CommissionModel::class,
            'rate_bp' => 'integer',
            'recurring_months' => 'integer',
            'payout_details' => 'encrypted',
            'social_links' => 'array',
        ];
    }

    /**
     * Keep only non-empty known platform URLs.
     *
     * @param  array<string, mixed>|null  $links
     * @return array<string, string>|null
     */
    public static function cleanSocialLinks(?array $links): ?array
    {
        if ($links === null) {
            return null;
        }

        $cleaned = [];

        foreach (array_keys(self::SOCIAL_LINK_PLATFORMS) as $platform) {
            $url = trim((string) ($links[$platform] ?? ''));

            if ($url !== '') {
                $cleaned[$platform] = $url;
            }
        }

        return $cleaned === [] ? null : $cleaned;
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

        static::saving(function (Affiliate $affiliate) {
            if ($affiliate->model !== null && $affiliate->model !== CommissionModel::RecurringMonths) {
                $affiliate->recurring_months = null;
            }

            if ($affiliate->status === AffiliateStatus::Approved && $affiliate->approved_at === null) {
                $affiliate->approved_at = now();
            }

            if ($affiliate->isDirty('social_links')) {
                $affiliate->social_links = self::cleanSocialLinks($affiliate->social_links);
            }
        });

        static::created(function (Affiliate $affiliate) {
            if ($affiliate->status === AffiliateStatus::Approved) {
                AffiliateApproved::dispatch($affiliate);
            }
        });

        static::updated(function (Affiliate $affiliate) {
            if ($affiliate->wasChanged('status') && $affiliate->status === AffiliateStatus::Approved) {
                AffiliateApproved::dispatch($affiliate);
            }
        });
    }

    protected static function newFactory(): AffiliateFactory
    {
        return AffiliateFactory::new();
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->useLogName('affiliates')
            ->logOnly(['name', 'email', 'code', 'status', 'rate_bp', 'model', 'recurring_months', 'payout_method'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges();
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

    public function canAccessPanel(Panel $panel): bool
    {
        return $panel->getId() === config('affiliates.panel.id', 'affiliates')
            && $this->status !== AffiliateStatus::Rejected;
    }

    public function approve(): void
    {
        $this->update(['status' => AffiliateStatus::Approved]);
    }

    public function reject(): void
    {
        $this->update(['status' => AffiliateStatus::Rejected]);
    }

    public function suspend(): void
    {
        $this->update(['status' => AffiliateStatus::Suspended]);
    }

    public function dealSummary(): string
    {
        return CommissionModel::summary($this->model, $this->rate_bp, $this->recurring_months);
    }

    public function referralUrl(?string $base = null): string
    {
        $base = rtrim($base ?? (string) config('app.url'), '/');

        return $base.'/?'.config('affiliates.query_parameter', 'ref').'='.$this->code;
    }

    /**
     * Sum of commission amounts (minor units) in a status; "owed" excludes amounts already in a payout.
     */
    public function totalFor(CommissionStatus $status): int
    {
        $query = $this->commissions()->where('status', $status);

        if ($status === CommissionStatus::Approved) {
            $query->whereNull('payout_id');
        }

        return (int) $query->sum('commission_amount');
    }

    /**
     * Like totalFor(), split by currency.
     *
     * @return array<string, int>
     */
    public function totalsByCurrency(CommissionStatus $status): array
    {
        return $this->commissions()
            ->where('status', $status)
            ->when($status === CommissionStatus::Approved, fn ($query) => $query->whereNull('payout_id'))
            ->groupBy('currency')
            ->selectRaw('currency, SUM(commission_amount) as total')
            ->pluck('total', 'currency')
            ->map(fn ($total) => (int) $total)
            ->all();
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

    public function payouts(): HasMany
    {
        return $this->hasMany(AffiliatePayout::class);
    }
}
