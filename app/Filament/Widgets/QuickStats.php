<?php

namespace App\Filament\Widgets;

use App\Models\Page;
use App\Models\PriceItem;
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
        return [
            Stat::make('Layanan Aktif', Service::active()->count())
                ->description('Jumlah layanan yang tampil di website')
                ->icon(Heroicon::OutlinedWrenchScrewdriver),
            Stat::make('Item Harga', PriceItem::query()->count())
                ->description('Total varian tarif & paket sewa')
                ->icon(Heroicon::OutlinedBanknotes),
            Stat::make('Halaman Terbit', Page::published()->count())
                ->description('Halaman publik yang sudah tayang')
                ->icon(Heroicon::OutlinedDocumentText),
        ];
    }
}
