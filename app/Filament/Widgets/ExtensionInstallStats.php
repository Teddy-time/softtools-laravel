<?php

namespace App\Filament\Widgets;

use App\Services\ExtensionLifecycleService;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ExtensionInstallStats extends StatsOverviewWidget
{
    protected static ?int $sort = 2;

    protected function getStats(): array
    {
        $lifecycle = app(ExtensionLifecycleService::class);

        $lifetime = $lifecycle->lifetimeInstalls();
        $active7 = $lifecycle->activeWithinDays(7);
        $active30 = $lifecycle->activeWithinDays(30);
        $uninstalls = $lifecycle->uninstalls();

        return [
            Stat::make('Lifetime installs', number_format($lifetime))
                ->description('Unique devices with an install event')
                ->icon(Heroicon::OutlinedComputerDesktop),
            Stat::make('Active (7 days)', number_format($active7))
                ->description(number_format($active30).' active in 30 days')
                ->icon(Heroicon::OutlinedSignal),
            Stat::make('Uninstalls', number_format($uninstalls))
                ->description('Uninstall landing page hits (floor)')
                ->icon(Heroicon::OutlinedArrowRightStartOnRectangle),
        ];
    }
}
