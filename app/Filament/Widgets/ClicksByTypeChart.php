<?php

namespace App\Filament\Widgets;

use App\Enums\ClickType;
use App\Models\ClickEvent;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;

class ClicksByTypeChart extends ChartWidget
{
    use InteractsWithPageFilters;

    protected ?string $heading = 'Klik Berdasarkan Jenis';

    protected ?string $description = 'Sebaran klik pengunjung menurut jenis tombol atau tautan.';

    protected ?string $maxHeight = '300px';

    /**
     * Build doughnut chart data grouped by ClickType.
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

        $counts = ClickEvent::query()
            ->toBase()
            ->selectRaw('type, COUNT(*) as total')
            ->where('created_at', '>=', $start)
            ->groupBy('type')
            ->pluck('total', 'type');

        $palette = [
            ClickType::Whatsapp->value => '#16a34a',
            ClickType::Phone->value => '#f59e0b',
            ClickType::Email->value => '#3b82f6',
            ClickType::Cta->value => '#ff5a1f',
            ClickType::Service->value => '#111214',
            ClickType::Social->value => '#8b5cf6',
        ];

        $labels = [];
        $data = [];
        $colors = [];

        foreach (ClickType::cases() as $case) {
            $labels[] = $case->label();
            $data[] = (int) ($counts[$case->value] ?? 0);
            $colors[] = $palette[$case->value] ?? '#78716c';
        }

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Klik',
                    'data' => $data,
                    'backgroundColor' => $colors,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    /**
     * Resolve the active reporting period in days from the shared page filter.
     */
    protected function getDays(): int
    {
        $days = (int) ($this->pageFilters['days'] ?? 30);

        return in_array($days, [7, 30, 90], true) ? $days : 30;
    }
}
