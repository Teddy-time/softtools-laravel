<?php

namespace SoftTools\Affiliates\Support;

use Filament\Facades\Filament;
use Illuminate\Support\Facades\Route;
use SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\AffiliateResource;
use SoftTools\Affiliates\Filament\AffiliatesPlugin;
use SoftTools\Affiliates\Models\Affiliate;
use Throwable;

/**
 * URLs used in emails and pages; each returns null when the target is not available.
 */
class Links
{
    public static function panel(string $route = 'pages.dashboard'): ?string
    {
        $name = 'filament.'.config('affiliates.panel.id', 'affiliates').'.'.$route;

        return config('affiliates.panel.enabled', true) && Route::has($name) ? route($name) : null;
    }

    public static function login(): ?string
    {
        return static::panel('auth.login');
    }

    public static function apply(): ?string
    {
        return static::panel('auth.register');
    }

    public static function setPassword(): ?string
    {
        return static::panel('auth.password-reset.request');
    }

    public static function terms(): ?string
    {
        $terms = config('affiliates.terms');

        if (! is_string($terms) || $terms === '') {
            return null;
        }

        [$name, $fragment] = array_pad(explode('#', $terms, 2), 2, null);

        if (Route::has($name)) {
            return route($name).($fragment ? "#{$fragment}" : '');
        }

        return str_starts_with($terms, 'http') || str_starts_with($terms, '/') ? url($terms) : null;
    }

    public static function adminAffiliate(Affiliate $affiliate): ?string
    {
        foreach (Filament::getPanels() as $panel) {
            if ($panel->hasPlugin(AffiliatesPlugin::ID)) {
                try {
                    return AffiliateResource::getUrl('view', ['record' => $affiliate], panel: $panel->getId());
                } catch (Throwable) {
                    return null;
                }
            }
        }

        return null;
    }
}
