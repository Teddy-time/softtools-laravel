<?php

namespace SoftTools\Affiliates\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use SoftTools\Affiliates\Enums\AffiliateStatus;
use SoftTools\Affiliates\Enums\CommissionModel;
use SoftTools\Affiliates\Models\Affiliate;

class CreateAffiliateCommand extends Command
{
    protected $signature = 'affiliates:create
        {email : Affiliate email address}
        {--name= : Display name (defaults to the email)}
        {--code= : Referral code used in ?ref=CODE (random if omitted)}
        {--rate= : Commission rate in percent, e.g. 25}
        {--model= : first_payment, recurring_months or recurring_lifetime}
        {--months= : Months of recurring commission (recurring_months only)}';

    protected $description = 'Create an approved affiliate';

    public function handle(): int
    {
        $data = [
            'email' => strtolower(trim((string) $this->argument('email'))),
            'name' => $this->option('name') ?: $this->argument('email'),
            'code' => $this->option('code') !== null ? Affiliate::normalizeCode((string) $this->option('code')) : null,
            'rate' => $this->option('rate'),
            'model' => $this->option('model'),
            'months' => $this->option('months'),
        ];

        $validator = Validator::make($data, [
            'email' => ['required', 'email', Rule::unique('affiliates', 'email')],
            'code' => ['nullable', 'regex:'.Affiliate::CODE_PATTERN, Rule::unique('affiliates', 'code')],
            'rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'model' => ['nullable', Rule::enum(CommissionModel::class)],
            'months' => ['nullable', 'integer', 'min:1', 'max:120'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $model = $data['model'] !== null ? CommissionModel::from($data['model']) : null;

        $affiliate = Affiliate::query()->create(array_filter([
            'email' => $data['email'],
            'name' => $data['name'],
            'code' => $data['code'],
            'status' => AffiliateStatus::Approved,
            'approved_at' => now(),
            'rate_bp' => $data['rate'] !== null ? (int) round(((float) $data['rate']) * 100) : null,
            'model' => $model,
            'recurring_months' => $data['months'] !== null ? (int) $data['months'] : null,
        ], fn ($value) => $value !== null));

        $this->info("Created affiliate #{$affiliate->id} ({$affiliate->email})");
        $this->line('Referral link: '.$affiliate->referralUrl());

        return self::SUCCESS;
    }
}
