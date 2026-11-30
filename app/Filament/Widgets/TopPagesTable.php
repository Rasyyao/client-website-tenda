<?php

namespace App\Filament\Widgets;

use App\Models\PageView;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class TopPagesTable extends TableWidget
{
    use InteractsWithPageFilters;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Halaman Terpopuler')
            ->description('Urutan halaman website yang paling sering dikunjungi pada periode terpilih.')
            ->query(function (): Builder {
                $start = now()->subDays($this->getDays() - 1)->startOfDay();

                return PageView::query()
                    ->selectRaw('MIN(id) as id, path, COUNT(*) as views_count, COUNT(DISTINCT visitor_hash) as visitors_count')
                    ->where('created_at', '>=', $start)
                    ->groupBy('path');
            })
            ->defaultSort('views_count', 'desc')
            ->defaultKeySort(false)
            ->paginated([10, 25])
            ->columns([
                TextColumn::make('path')
                    ->label('Alamat Halaman')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('views_count')
                    ->label('Kunjungan')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('visitors_count')
                    ->label('Pengunjung Unik')
                    ->numeric()
                    ->sortable(),
            ])
            ->emptyStateHeading('Belum ada data kunjungan')
            ->emptyStateDescription('Statistik halaman populer akan muncul otomatis setelah ada pengunjung di website.');
    }

    /**
     * Resolve a deterministic table key for grouped aggregate rows.
     *
     * @param  Model|array<string, mixed>  $record
     */
    public function getTableRecordKey(Model|array $record): string
    {
        if ($record instanceof Model) {
            return (string) ($record->getAttribute('id') ?? $record->getAttribute('path'));
        }

        return (string) ($record['id'] ?? $record['path'] ?? '');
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
