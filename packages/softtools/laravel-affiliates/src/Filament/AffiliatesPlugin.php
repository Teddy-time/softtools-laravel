<?php

namespace SoftTools\Affiliates\Filament;

use Filament\Contracts\Plugin;
use Filament\Facades\Filament;
use Filament\Panel;
use SoftTools\Affiliates\Filament\Admin\Resources\Affiliates\AffiliateResource;
use SoftTools\Affiliates\Filament\Admin\Resources\Payouts\PayoutResource;
use SoftTools\Affiliates\Http\Middleware\EnsureAffiliatesAreEnabled;

/**
 * Adds affiliate management to a host app's admin panel:
 *
 *     $panel->plugin(AffiliatesPlugin::make())
 */
class AffiliatesPlugin implements Plugin
{
    protected string $navigationGroup = 'Affiliates';

    public static function make(): static
    {
        return app(static::class);
    }

    public const ID = 'softtools-affiliates';

    public static function current(): ?static
    {
        $panel = Filament::getCurrentPanel();

        /** @var static|null */
        return $panel?->hasPlugin(self::ID) ? $panel->getPlugin(self::ID) : null;
    }

    public function getId(): string
    {
        return self::ID;
    }

    public function navigationGroup(string $group): static
    {
        $this->navigationGroup = $group;

        return $this;
    }

    public function getNavigationGroup(): string
    {
        return $this->navigationGroup;
    }

    public function register(Panel $panel): void
    {
        // Always registered; while config('affiliates.enabled') is off the screens
        // are hidden and 404, checked per request so it can differ per site.
        $panel->middleware([EnsureAffiliatesAreEnabled::class]);

        $panel->resources([
            AffiliateResource::class,
            PayoutResource::class,
        ]);
    }

    public function boot(Panel $panel): void {}
}
