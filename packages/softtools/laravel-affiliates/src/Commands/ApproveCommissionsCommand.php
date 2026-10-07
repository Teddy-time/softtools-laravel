<?php

namespace SoftTools\Affiliates\Commands;

use Illuminate\Console\Command;
use SoftTools\Affiliates\Enums\CommissionStatus;
use SoftTools\Affiliates\Models\AffiliateCommission;

class ApproveCommissionsCommand extends Command
{
    protected $signature = 'affiliates:approve-commissions';

    protected $description = 'Mark pending commissions as owed once their hold period has passed';

    public function handle(): int
    {
        $now = now();

        $count = AffiliateCommission::query()
            ->where('status', CommissionStatus::Pending)
            ->where('available_at', '<=', $now)
            ->update([
                'status' => CommissionStatus::Approved,
                'approved_at' => $now,
                'updated_at' => $now,
            ]);

        $this->info("Approved {$count} commission(s).");

        return self::SUCCESS;
    }
}
