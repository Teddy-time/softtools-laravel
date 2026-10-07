<?php

namespace App\Listeners;

use App\Payments\Events\PaymentReceived;
use App\Payments\Events\PaymentRefunded;
use SoftTools\Affiliates\Data\Refund;
use SoftTools\Affiliates\Data\Sale;
use SoftTools\Affiliates\Facades\Affiliates;

/**
 * Glue between this app's payment events and the affiliates package.
 * Registered by Laravel's listener discovery (app/Listeners).
 */
class RecordAffiliateCommission
{
    public function handlePaymentReceived(PaymentReceived $payment): void
    {
        Affiliates::recordSale(new Sale(
            provider: $payment->provider,
            orderId: $payment->orderId,
            amount: $payment->amount,
            currency: $payment->currency,
            customerEmail: $payment->customerEmail,
            paidAt: $payment->paidAt,
            referralCode: Affiliates::codeFromMetadata($payment->metadata),
            subscriptionId: $payment->subscriptionId,
            customerReference: $payment->customerId,
        ));
    }

    public function handlePaymentRefunded(PaymentRefunded $refund): void
    {
        Affiliates::recordRefund(new Refund(
            provider: $refund->provider,
            orderId: $refund->orderId,
            totalRefunded: $refund->totalRefunded,
            refundedAt: $refund->refundedAt,
        ));
    }
}
