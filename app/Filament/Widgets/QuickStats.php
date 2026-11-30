<?php

namespace App\Filament\Widgets;

use App\Models\PageView;
use App\Models\PriceItem;
use App\Models\Project;
use App\Models\Service;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class QuickStats extends StatsOverviewWidget
{
    /**
     * Get the quick overview stats for the admin dashboard.
     *
     * @return array<int, Stat>
     */
    protected function getStats(): array
    {
        $todayViews = PageView::query()
            ->where('created_at', '>=', now()->startOfDay())
            ->count();

        return [
            Stat::make('Layanan Aktif', Service::query()->active()->count())
                ->description('Jumlah layanan yang tampil di website')
                ->icon(Heroicon::OutlinedWrenchScrewdriver),
            Stat::make('Item Harga', PriceItem::query()->count())
                ->description('Total varian ukuran & paket sewa')
                ->icon(Heroicon::OutlinedBanknotes),
            Stat::make('Dokumentasi Proyek', Project::query()->active()->count())
                ->description('Proyek aktif di galeri Beranda')
                ->icon(Heroicon::OutlinedPhoto),
            Stat::make('Kunjungan Hari Ini', number_format($todayViews, 0, ',', '.'))
                ->description('Total halaman dibuka sejak pukul 00.00')
                ->icon(Heroicon::OutlinedEye)
                ->color('primary'),
        ];
    }
}
