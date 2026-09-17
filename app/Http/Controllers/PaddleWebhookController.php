<?php

namespace App\Http\Controllers;

use App\Services\LicenseService;
use App\Services\PaddleCustomerProvisioner;
use Laravel\Paddle\Http\Controllers\WebhookController as CashierWebhookController;

class PaddleWebhookController extends CashierWebhookController
{
    public function __construct(
        protected PaddleCustomerProvisioner $provisioner,
        protected LicenseService $licenses,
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

        $this->licenses->issueFromSubscriptionPayload($payload);
    }

    protected function handleSubscriptionUpdated(array $payload): void
    {
        parent::handleSubscriptionUpdated($payload);

        $status = $payload['data']['status'] ?? null;

        if (in_array($status, ['canceled', 'paused'], true)) {
            return;
        }

        $this->licenses->issueFromSubscriptionPayload($payload);
    }

    protected function handleSubscriptionCanceled(array $payload): void
    {
        parent::handleSubscriptionCanceled($payload);

        $this->licenses->revokeFromSubscriptionPayload($payload);
    }

    protected function handleTransactionCompleted(array $payload): void
    {
        parent::handleTransactionCompleted($payload);

        $this->licenses->issueFromTransactionPayload($payload);
    }

    protected function handleAdjustmentCreated(array $payload): void
    {
        $this->licenses->revokeFromAdjustmentPayload($payload);
    }

    protected function handleAdjustmentUpdated(array $payload): void
    {
        $this->licenses->revokeFromAdjustmentPayload($payload);
    }
}
