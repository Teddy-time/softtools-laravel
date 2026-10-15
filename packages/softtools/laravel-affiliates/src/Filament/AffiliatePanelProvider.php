<?php

namespace SoftTools\Affiliates\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Route;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use SoftTools\Affiliates\Filament\Affiliate\Pages\ApplicationStatus;
use SoftTools\Affiliates\Filament\Affiliate\Pages\Apply;
use SoftTools\Affiliates\Filament\Affiliate\Pages\Dashboard;
use SoftTools\Affiliates\Filament\Affiliate\Pages\PayoutDetails;
use SoftTools\Affiliates\Filament\Affiliate\Resources\Commissions\CommissionResource;
use SoftTools\Affiliates\Filament\Affiliate\Resources\Payouts\PayoutResource;
use SoftTools\Affiliates\Http\Middleware\EnsureAffiliateIsApproved;
use SoftTools\Affiliates\Http\Middleware\EnsureAffiliatesAreEnabled;

class AffiliatePanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        $panel = $panel
            ->id((string) config('affiliates.panel.id', 'affiliates'))
            ->path((string) config('affiliates.panel.path', 'affiliates'))
            ->brandName(fn () => config('affiliates.panel.brand_name') ?? config('app.name').' Affiliates')
            ->authGuard((string) config('affiliates.panel.guard', 'affiliate'))
            ->authPasswordBroker((string) config('affiliates.panel.password_broker', 'affiliates'))
            ->login()
            ->passwordReset()
            ->emailVerification()
            ->profile(isSimple: false)
            ->colors([
                'primary' => Color::Emerald,
            ])
            ->pages([
                Dashboard::class,
                PayoutDetails::class,
            ])
            ->resources([
                CommissionResource::class,
                PayoutResource::class,
            ])
            ->authenticatedRoutes(function (): void {
                Route::get('/application-status', ApplicationStatus::class)->name('application-status');
            })
            ->middleware([
                EnsureAffiliatesAreEnabled::class.':panel',
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
                EnsureAffiliateIsApproved::class,
            ]);

        if (config('affiliates.panel.registration', true)) {
            $panel->registration(Apply::class)->registrationRouteSlug('apply');
        }

        return $panel;
    }
}
