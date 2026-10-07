<?php

namespace SoftTools\Affiliates\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use SoftTools\Affiliates\Enums\AffiliateStatus;
use SoftTools\Affiliates\Enums\CommissionModel;
use SoftTools\Affiliates\Models\Affiliate;

/**
 * @extends Factory<Affiliate>
 */
class AffiliateFactory extends Factory
{
    protected $model = Affiliate::class;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => 'password',
            'status' => AffiliateStatus::Approved,
            'rate_bp' => 2500,
            'model' => CommissionModel::RecurringMonths,
            'recurring_months' => 12,
            'approved_at' => now(),
        ];
    }

    public function pending(): static
    {
        return $this->state(['status' => AffiliateStatus::Pending, 'approved_at' => null]);
    }

    public function suspended(): static
    {
        return $this->state(['status' => AffiliateStatus::Suspended]);
    }

    public function rejected(): static
    {
        return $this->state(['status' => AffiliateStatus::Rejected, 'approved_at' => null]);
    }

    public function unverified(): static
    {
        return $this->state(['email_verified_at' => null]);
    }

    public function deal(CommissionModel $model, int $rateBp = 2500, ?int $months = null): static
    {
        return $this->state([
            'model' => $model,
            'rate_bp' => $rateBp,
            'recurring_months' => $model === CommissionModel::RecurringMonths ? ($months ?? 12) : null,
        ]);
    }
}
