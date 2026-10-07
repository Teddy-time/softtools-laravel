<?php

namespace SoftTools\Affiliates;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use SoftTools\Affiliates\Enums\CommissionStatus;
use SoftTools\Affiliates\Events\PayoutRecorded;
use SoftTools\Affiliates\Models\Affiliate;
use SoftTools\Affiliates\Models\AffiliateCommission;
use SoftTools\Affiliates\Models\AffiliatePayout;

/**
 * Owed balances and recording money sent to affiliates. Paying out is
 * manual (PayPal, Wise, bank); this records it and settles the commissions.
 */
class Payouts
{
    /**
     * Owed amount (minor units) per currency for one affiliate, net of negative adjustments.
     *
     * @return array<string, int>
     */
    public function owedByCurrency(Affiliate $affiliate): array
    {
        return AffiliateCommission::query()
            ->owed()
            ->where('affiliate_id', $affiliate->id)
            ->groupBy('currency')
            ->selectRaw('currency, SUM(commission_amount) as total')
            ->pluck('total', 'currency')
            ->map(fn ($total) => (int) $total)
            ->all();
    }

    /**
     * Affiliates whose owed balance in $currency is at least $minimum.
     *
     * @param  Builder<Affiliate>  $query
     * @return Builder<Affiliate>
     */
    public function whereOwedAtLeast(Builder $query, int $minimum, ?string $currency = null): Builder
    {
        return $query->whereIn('affiliates.id', AffiliateCommission::query()
            ->owed()
            ->when($currency, fn (Builder $q) => $q->where('currency', $currency))
            ->select('affiliate_id')
            ->groupBy('affiliate_id')
            ->havingRaw('SUM(commission_amount) >= ?', [max(1, $minimum)]));
    }

    /**
     * Settle every owed commission in $currency for the affiliate as one payout.
     *
     * @throws RuntimeException when nothing positive is owed in that currency
     */
    public function record(
        Affiliate $affiliate,
        string $currency,
        ?string $method = null,
        ?string $reference = null,
        ?string $notes = null,
        ?CarbonInterface $paidAt = null,
    ): AffiliatePayout {
        $currency = strtoupper($currency);
        $paidAt ??= now();

        $payout = DB::transaction(function () use ($affiliate, $currency, $method, $reference, $notes, $paidAt) {
            /** @var Collection<int, AffiliateCommission> $commissions */
            $commissions = AffiliateCommission::query()
                ->owed()
                ->where('affiliate_id', $affiliate->id)
                ->where('currency', $currency)
                ->lockForUpdate()
                ->get();

            $amount = (int) $commissions->sum('commission_amount');

            if ($amount <= 0) {
                throw new RuntimeException("Nothing is owed to {$affiliate->email} in {$currency}.");
            }

            $payout = $affiliate->payouts()->create([
                'amount' => $amount,
                'currency' => $currency,
                'method' => $method ?? $affiliate->payout_method,
                'reference' => $reference,
                'notes' => $notes,
                'paid_at' => $paidAt,
            ]);

            AffiliateCommission::query()
                ->whereKey($commissions->modelKeys())
                ->update([
                    'status' => CommissionStatus::Paid,
                    'payout_id' => $payout->id,
                    'paid_at' => $paidAt,
                    'updated_at' => now(),
                ]);

            return $payout;
        });

        PayoutRecorded::dispatch($payout);

        return $payout;
    }
}
