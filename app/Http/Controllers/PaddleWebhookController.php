<?php

namespace App\Http\Controllers;

use App\Payments\Providers\Paddle\PaddleCustomerProvisioner;
use App\Payments\Providers\Paddle\PaddleWebhookMapper;
use Laravel\Paddle\Http\Controllers\WebhookController as CashierWebhookController;

class PaddleWebhookController extends CashierWebhookController
{
    public function __construct(
        protected PaddleCustomerProvisioner $provisioner,
        protected PaddleWebhookMapper $mapper,
    ) {
        parent::__construct();
    }

    /**
     * @param  string  $customerId
     * @return \Laravel\Paddle\Billable|\App\Models\User|null
     */
    protected function findBillable($customerId)
    {
        if ($billable = parent::findBillable($customerId)) {
            return $billable;
        }

        return $this->provisioner->provision($customerId);
    }

    protected function handleSubscriptionCreated(array $payload): void
    {
        parent::handleSubscriptionCreated($payload);

        $this->mapper->fulfillSubscription($payload);
    }

    protected function handleSubscriptionUpdated(array $payload): void
    {
        parent::handleSubscriptionUpdated($payload);

        $status = $payload['data']['status'] ?? null;

        if (in_array($status, ['canceled', 'paused'], true)) {
            return;
        }

        $this->mapper->fulfillSubscription($payload);
    }

    protected function handleSubscriptionCanceled(array $payload): void
    {
        parent::handleSubscriptionCanceled($payload);

        $this->mapper->revokeSubscription($payload);
    }

    protected function handleTransactionCompleted(array $payload): void
    {
        parent::handleTransactionCompleted($payload);

        $this->mapper->fulfillTransaction($payload);
        $this->mapper->recordPaymentReceived($payload);
    }

    protected function handleAdjustmentCreated(array $payload): void
    {
        $this->mapper->revokeAdjustment($payload);
        $this->mapper->recordPaymentRefunded($payload);
    }

    protected function handleAdjustmentUpdated(array $payload): void
    {
        $this->mapper->revokeAdjustment($payload);
        $this->mapper->recordPaymentRefunded($payload);
    }
}
