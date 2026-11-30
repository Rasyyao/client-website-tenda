<?php

namespace App\Filament\Widgets;

use App\Enums\ClickType;
use App\Models\ClickEvent;
use App\Models\PageView;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TrafficOverview extends StatsOverviewWidget
{
    use InteractsWithPageFilters;

    /**
     * Get traffic and click conversion metrics with 7-day sparklines.
     *
     * @return array<int, Stat>
     */
    protected function getStats(): array
    {
        $days = $this->getDays();
        $periodStart = now()->subDays($days - 1)->startOfDay();
        $periodLabel = $days.' hari terakhir';

        $viewsCount = PageView::query()
            ->where('created_at', '>=', $periodStart)
            ->count();

        $uniqueVisitors = PageView::query()
            ->where('created_at', '>=', $periodStart)
            ->distinct()
            ->count('visitor_hash');

        $whatsappClicks = ClickEvent::query()
            ->where('created_at', '>=', $periodStart)
            ->where('type', ClickType::Whatsapp)
            ->count();

        $phoneClicks = ClickEvent::query()
            ->where('created_at', '>=', $periodStart)
            ->where('type', ClickType::Phone)
            ->count();

        $totalClicks = ClickEvent::query()
            ->where('created_at', '>=', $periodStart)
            ->count();

        $conversionRate = $uniqueVisitors > 0
            ? round(($totalClicks / $uniqueVisitors) * 100, 1)
            : 0.0;

        $sparklines = $this->buildSevenDaySparklines();

        return [
            Stat::make('Kunjungan', number_format($viewsCount, 0, ',', '.'))
                ->description('Total tampilan halaman · '.$periodLabel)
                ->icon(Heroicon::OutlinedEye)
                ->chart($sparklines['views'])
                ->color('primary'),
            Stat::make('Pengunjung Unik', number_format($uniqueVisitors, 0, ',', '.'))
                ->description('Perkiraan pengunjung · '.$periodLabel)
                ->icon(Heroicon::OutlinedUsers)
                ->chart($sparklines['visitors'])
                ->color('info'),
            Stat::make('Klik WhatsApp', number_format($whatsappClicks, 0, ',', '.'))
                ->description('Klik tombol chat WA · '.$periodLabel)
                ->icon(Heroicon::OutlinedChatBubbleLeftRight)
                ->chart($sparklines['whatsapp'])
                ->color('success'),
            Stat::make('Klik Telepon', number_format($phoneClicks, 0, ',', '.'))
                ->description('Klik nomor telepon · '.$periodLabel)
                ->icon(Heroicon::OutlinedPhone)
                ->chart($sparklines['phone'])
                ->color('warning'),
            Stat::make('Konversi', number_format($conversionRate, 1, ',', '.').'%')
                ->description('Rasio klik dibanding pengunjung unik')
                ->icon(Heroicon::OutlinedArrowTrendingUp)
                ->chart($sparklines['conversion'])
                ->color('primary'),
        ];
    }

    /**
     * Resolve the active reporting period in days from the shared page filter.
     */
    protected function getDays(): int
    {
        $days = (int) ($this->pageFilters['days'] ?? 30);

        return in_array($days, [7, 30, 90], true) ? $days : 30;
    }

    /**
     * Build 7-day sparkline series for each metric, filling missing days with zero.
     *
     * @return array{
     *     views: array<int, float>,
     *     visitors: array<int, float>,
     *     whatsapp: array<int, float>,
     *     phone: array<int, float>,
     *     conversion: array<int, float>,
     * }
     */
    protected function buildSevenDaySparklines(): array
    {
        $sparkStart = now()->subDays(6)->startOfDay();

        $viewRows = PageView::query()
            ->toBase()
            ->selectRaw('DATE(created_at) as day, COUNT(*) as views, COUNT(DISTINCT visitor_hash) as visitors')
            ->where('created_at', '>=', $sparkStart)
            ->groupByRaw('DATE(created_at)')
            ->get()
            ->keyBy('day');

        $clickRows = ClickEvent::query()
            ->toBase()
            ->selectRaw('DATE(created_at) as day, type, COUNT(*) as total')
            ->where('created_at', '>=', $sparkStart)
            ->groupByRaw('DATE(created_at), type')
            ->get();

        /** @var array<string, array{whatsapp: int, phone: int, total: int}> $clicksByDay */
        $clicksByDay = [];

        foreach ($clickRows as $row) {
            $day = (string) $row->day;
            $type = (string) $row->type;
            $count = (int) $row->total;

            if (! isset($clicksByDay[$day])) {
                $clicksByDay[$day] = ['whatsapp' => 0, 'phone' => 0, 'total' => 0];
            }

            $clicksByDay[$day]['total'] += $count;

            if ($type === ClickType::Whatsapp->value) {
                $clicksByDay[$day]['whatsapp'] += $count;
            } elseif ($type === ClickType::Phone->value) {
                $clicksByDay[$day]['phone'] += $count;
            }
        }

        $series = [
            'views' => [],
            'visitors' => [],
            'whatsapp' => [],
            'phone' => [],
            'conversion' => [],
        ];

        for ($offset = 6; $offset >= 0; $offset--) {
            $dayKey = now()->subDays($offset)->format('Y-m-d');
            $dayViews = (int) ($viewRows->get($dayKey)?->views ?? 0);
            $dayVisitors = (int) ($viewRows->get($dayKey)?->visitors ?? 0);
            $dayWhatsapp = $clicksByDay[$dayKey]['whatsapp'] ?? 0;
            $dayPhone = $clicksByDay[$dayKey]['phone'] ?? 0;
            $dayTotalClicks = $clicksByDay[$dayKey]['total'] ?? 0;

            $series['views'][] = (float) $dayViews;
            $series['visitors'][] = (float) $dayVisitors;
            $series['whatsapp'][] = (float) $dayWhatsapp;
            $series['phone'][] = (float) $dayPhone;
            $series['conversion'][] = $dayVisitors > 0
                ? round(($dayTotalClicks / $dayVisitors) * 100, 1)
                : 0.0;
        }

        return $series;
    }
}
