<?php

namespace App\Filament\Widgets;

use App\Models\PageView;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;

class TrafficChart extends ChartWidget
{
    use InteractsWithPageFilters;

    protected ?string $heading = 'Tren Kunjungan Harian';

    protected ?string $description = 'Perbandingan total kunjungan dan pengunjung unik per hari.';

    protected int|string|array $columnSpan = 'full';

    protected ?string $maxHeight = '300px';

    /**
     * Build daily visits and unique visitor line series, filling empty days with zero.
     *
     * @return array{
     *     datasets: array<int, array<string, mixed>>,
     *     labels: array<int, string>,
     * }
     */
    protected function getData(): array
    {
        $days = $this->getDays();
        $start = now()->subDays($days - 1)->startOfDay();

        $rows = PageView::query()
            ->toBase()
            ->selectRaw('DATE(created_at) as day, COUNT(*) as views, COUNT(DISTINCT visitor_hash) as visitors')
            ->where('created_at', '>=', $start)
            ->groupByRaw('DATE(created_at)')
            ->get()
            ->keyBy('day');

        $labels = [];
        $views = [];
        $visitors = [];

        for ($offset = $days - 1; $offset >= 0; $offset--) {
            $date = now()->subDays($offset);
            $dayKey = $date->format('Y-m-d');
            $row = $rows->get($dayKey);

            $labels[] = $date->format('d M');
            $views[] = (int) ($row?->views ?? 0);
            $visitors[] = (int) ($row?->visitors ?? 0);
        }

        return [
            'datasets' => [
                [
                    'label' => 'Kunjungan',
                    'data' => $views,
                    'borderColor' => '#ff5a1f',
                    'backgroundColor' => 'rgba(255, 90, 31, 0.14)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
                [
                    'label' => 'Pengunjung Unik',
                    'data' => $visitors,
                    'borderColor' => '#111214',
                    'backgroundColor' => 'rgba(17, 18, 20, 0.08)',
                    'fill' => false,
                    'tension' => 0.3,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    /**
     * Resolve the active reporting period in days (defaults to 30 when rendered on Dashboard).
     */
    protected function getDays(): int
    {
        $days = (int) ($this->pageFilters['days'] ?? 30);

        return in_array($days, [7, 30, 90], true) ? $days : 30;
    }
}
