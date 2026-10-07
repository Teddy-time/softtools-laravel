<?php

namespace SoftTools\Affiliates\Filament\Affiliate\Pages;

use Filament\Facades\Filament;
use Filament\Pages\SimplePage;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Schema;
use Illuminate\Contracts\Support\Htmlable;
use SoftTools\Affiliates\Enums\AffiliateStatus;
use SoftTools\Affiliates\Models\Affiliate;

/**
 * Shown to affiliates who can log in but are not approved (pending or suspended).
 */
class ApplicationStatus extends SimplePage
{
    public function mount(): void
    {
        $affiliate = $this->affiliate();

        if (! $affiliate->hasVerifiedEmail() && Filament::hasEmailVerification()) {
            $this->redirect(Filament::getEmailVerificationPromptUrl());

            return;
        }

        if ($affiliate->isApproved()) {
            $this->redirect(Filament::getUrl());
        }
    }

    protected function affiliate(): Affiliate
    {
        /** @var Affiliate $affiliate */
        $affiliate = Filament::auth()->user();

        return $affiliate;
    }

    public function getTitle(): string|Htmlable
    {
        return match ($this->affiliate()->status) {
            AffiliateStatus::Suspended => 'Account suspended',
            default => 'Application received',
        };
    }

    public function content(Schema $schema): Schema
    {
        $affiliate = $this->affiliate();

        $messages = match ($affiliate->status) {
            AffiliateStatus::Suspended => [
                'Your affiliate account is suspended, so new referrals do not earn commission.',
                'If you think this is a mistake, please get in touch with us.',
            ],
            default => [
                "Thanks for applying, {$affiliate->name}. We review every application by hand.",
                "We will email {$affiliate->email} as soon as your account is approved. You can then log in to get your referral link.",
            ],
        };

        return $schema->components(array_map(fn (string $message) => Text::make($message), $messages));
    }
}
