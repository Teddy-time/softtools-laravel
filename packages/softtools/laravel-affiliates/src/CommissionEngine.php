<?php

namespace SoftTools\Affiliates;

use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use SoftTools\Affiliates\Data\Refund;
use SoftTools\Affiliates\Data\Sale;
use SoftTools\Affiliates\Enums\CommissionStatus;
use SoftTools\Affiliates\Enums\CommissionType;
use SoftTools\Affiliates\Events\CommissionAdjusted;
use SoftTools\Affiliates\Events\CommissionRecorded;
use SoftTools\Affiliates\Models\Affiliate;
use SoftTools\Affiliates\Models\AffiliateCommission;
use SoftTools\Affiliates\Models\AffiliateReferral;

/**
 * Turns paid orders into commissions and applies refunds to them.
 *
 * Attribution: a renewal belongs to the referral that owns its subscription.
 * Any other paid order needs a referral code in its metadata and starts a new
 * referral with a copy of the affiliate's current deal.
 */
class CommissionEngine
{
    public function __construct(
        protected Affiliates $affiliates,
    ) {}

    public function recordSale(Sale $sale): ?AffiliateCommission
    {
        if ($existing = $this->saleCommission($sale->provider, $sale->orderId)) {
            return $existing;
        }

        if ($sale->amount <= 0) {
            return null;
        }

        try {
            $commission = DB::transaction(fn () => $this->createSaleCommission($sale));
        } catch (UniqueConstraintViolationException) {
            // A concurrent delivery of the same webhook won the race.
            return $this->saleCommission($sale->provider, $sale->orderId);
        }

        if ($commission) {
            CommissionRecorded::dispatch($commission);
        }

        return $commission;
    }

    public function recordRefund(Refund $refund): ?AffiliateCommission
    {
        $adjustment = null;

        $commission = DB::transaction(function () use ($refund, &$adjustment) {
            $commission = AffiliateCommission::query()
                ->where('provider', $refund->provider)
                ->where('reference', $refund->orderId)
                ->where('type', CommissionType::Sale)
                ->lockForUpdate()
                ->first();

            if (! $commission || $commission->status === CommissionStatus::Reversed) {
                return $commission;
            }

            $totalRefunded = min(
                $commission->sale_amount,
                max(0, $refund->totalRefunded ?? $commission->sale_amount),
            );

            if ($totalRefunded <= $commission->refunded_amount) {
                return $commission;
            }

            $remaining = $commission->sale_amount - $totalRefunded;
            $desired = AffiliateCommission::calculate($remaining, $commission->rate_bp);
            $commission->refunded_amount = $totalRefunded;

            if ($commission->status === CommissionStatus::Paid) {
                $effective = $commission->commission_amount + (int) $commission->adjustments()->sum('commission_amount');
                $delta = $desired - $effective;

                if ($delta < 0) {
                    $adjustment = $this->createRefundAdjustment($commission, $delta, $totalRefunded, $refund);
                }
            } elseif ($remaining === 0) {
                $commission->status = CommissionStatus::Reversed;
                $commission->reversed_at = $refund->refundedAt ?? now();
            } else {
                $commission->commission_amount = $desired;
            }

            $commission->save();

            return $commission;
        });

        if ($commission && ($adjustment || $commission->wasChanged())) {
            CommissionAdjusted::dispatch($commission, $adjustment);
        }

        return $commission;
    }

    protected function createSaleCommission(Sale $sale): ?AffiliateCommission
    {
        $referral = $this->resolveReferral($sale);

        if (! $referral) {
            return null;
        }

        $affiliate = $referral->affiliate;

        if (! $affiliate?->isApproved()) {
            Log::info('Affiliate commission skipped: affiliate not approved', [
                'affiliate_id' => $referral->affiliate_id,
                'order_id' => $sale->orderId,
            ]);

            return null;
        }

        if (! $referral->earnsOn($sale->paidAt)) {
            return null;
        }

        $amount = AffiliateCommission::calculate($sale->amount, $referral->rate_bp);

        if ($amount <= 0) {
            return null;
        }

        return $referral->commissions()->create([
            'site_id' => $this->affiliates->siteId(),
            'affiliate_id' => $affiliate->id,
            'type' => CommissionType::Sale,
            'provider' => $sale->provider,
            'reference' => $sale->orderId,
            'order_id' => $sale->orderId,
            'sale_amount' => $sale->amount,
            'rate_bp' => $referral->rate_bp,
            'commission_amount' => $amount,
            'currency' => strtoupper($sale->currency),
            'status' => CommissionStatus::Pending,
            'occurred_at' => $sale->paidAt,
            'available_at' => $sale->paidAt->addDays((int) config('affiliates.hold_days', 30)),
        ]);
    }

    protected function resolveReferral(Sale $sale): ?AffiliateReferral
    {
        if ($sale->subscriptionId) {
            $referral = AffiliateReferral::query()
                ->where('provider', $sale->provider)
                ->where('subscription_id', $sale->subscriptionId)
                ->first();

            if ($referral) {
                return $referral;
            }
        }

        $affiliate = $this->affiliates->findApprovedByCode($sale->referralCode);

        if (! $affiliate) {
            return null;
        }

        if ($this->isSelfReferral($affiliate, $sale)) {
            Log::info('Affiliate commission skipped: self-referral', [
                'affiliate_id' => $affiliate->id,
                'order_id' => $sale->orderId,
            ]);

            return null;
        }

        return $affiliate->referrals()->create([
            'site_id' => $this->affiliates->siteId(),
            'provider' => $sale->provider,
            'customer_email' => strtolower(trim($sale->customerEmail)),
            'customer_reference' => $sale->customerReference,
            'subscription_id' => $sale->subscriptionId,
            'rate_bp' => $affiliate->rate_bp,
            'model' => $affiliate->model,
            'recurring_months' => $affiliate->recurring_months,
            'first_paid_at' => $sale->paidAt,
        ]);
    }

    protected function isSelfReferral(Affiliate $affiliate, Sale $sale): bool
    {
        return strtolower(trim($sale->customerEmail)) === strtolower($affiliate->email);
    }

    protected function createRefundAdjustment(AffiliateCommission $commission, int $delta, int $totalRefunded, Refund $refund): AffiliateCommission
    {
        $now = now();

        return $commission->adjustments()->create([
            'site_id' => $commission->site_id,
            'affiliate_id' => $commission->affiliate_id,
            'referral_id' => $commission->referral_id,
            'type' => CommissionType::Adjustment,
            'provider' => $commission->provider,
            'reference' => 'refund:'.$commission->reference.':'.$totalRefunded,
            'order_id' => $commission->order_id,
            'sale_amount' => 0,
            'rate_bp' => $commission->rate_bp,
            'commission_amount' => $delta,
            'currency' => $commission->currency,
            'status' => CommissionStatus::Approved,
            'description' => 'Refund after payout',
            'occurred_at' => $refund->refundedAt ?? $now,
            'available_at' => $now,
            'approved_at' => $now,
        ]);
    }

    protected function saleCommission(string $provider, string $orderId): ?AffiliateCommission
    {
        return AffiliateCommission::query()
            ->where('provider', $provider)
            ->where('reference', $orderId)
            ->where('type', CommissionType::Sale)
            ->first();
    }
}
