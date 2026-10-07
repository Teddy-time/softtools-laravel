<?php

namespace SoftTools\Affiliates\Filament\Affiliate\Widgets;

use Carbon\CarbonImmutable;
use Filament\Facades\Filament;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Collection;
use SoftTools\Affiliates\Enums\CommissionType;
use SoftTools\Affiliates\Models\Affiliate;

class PerformanceChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected ?string $heading = 'Last 30 days';

    protected ?string $maxHeight = '260px';

    protected function getType(): string
    {
        return 'line';
    }

    protected function getData(): array
    {
        /** @var Affiliate $affiliate */
        $affiliate = Filament::auth()->user();
        $start = CarbonImmutable::today()->subDays(29);

        $clicks = $this->perDay($affiliate->clicks()->where('created_at', '>=', $start)->pluck('created_at'));
        $sales = $this->perDay($affiliate->commissions()
            ->where('type', CommissionType::Sale)
            ->where('occurred_at', '>=', $start)
            ->pluck('occurred_at'));

        $days = collect(range(0, 29))->map(fn (int $offset) => $start->addDays($offset));

        return [
            'datasets' => [
                [
                    'label' => 'Clicks',
                    'data' => $days->map(fn (CarbonImmutable $day) => $clicks[$day->toDateString()] ?? 0)->all(),
                ],
                [
                    'label' => 'Sales',
                    'data' => $days->map(fn (CarbonImmutable $day) => $sales[$day->toDateString()] ?? 0)->all(),
                    'borderColor' => '#f59e0b',
                    'backgroundColor' => '#f59e0b',
                ],
            ],
            'labels' => $days->map(fn (CarbonImmutable $day) => $day->format('M j'))->all(),
        ];
    }

    /**
     * @param  Collection<int, mixed>  $timestamps
     * @return array<string, int>
     */
    protected function perDay(Collection $timestamps): array
    {
        return $timestamps
            ->countBy(fn ($timestamp) => CarbonImmutable::parse($timestamp)->toDateString())
            ->all();
    }
}
