<?php

namespace App\Filament\Widgets;

use App\Enums\ClickType;
use App\Models\ClickEvent;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class TopClicksTable extends TableWidget
{
    use InteractsWithPageFilters;

    public function table(Table $table): Table
    {
        return $table
            ->heading('Tombol Paling Sering Diklik')
            ->description('Tombol aksi, WhatsApp, telepon, dan tautan dengan klik terbanyak.')
            ->query(function (): Builder {
                $start = now()->subDays($this->getDays() - 1)->startOfDay();

                return ClickEvent::query()
                    ->selectRaw('MIN(id) as id, type, label, COUNT(*) as clicks_count')
                    ->where('created_at', '>=', $start)
                    ->groupBy('type', 'label');
            })
            ->defaultSort('clicks_count', 'desc')
            ->defaultKeySort(false)
            ->paginated([10, 25])
            ->columns([
                TextColumn::make('type')
                    ->label('Jenis')
                    ->badge()
                    ->formatStateUsing(static function (ClickType|string|null $state): string {
                        if ($state instanceof ClickType) {
                            return $state->label();
                        }

                        return ClickType::tryFrom((string) $state)?->label() ?? (string) $state;
                    })
                    ->color(static function (ClickType|string|null $state): string {
                        $type = $state instanceof ClickType ? $state : ClickType::tryFrom((string) $state);

                        return match ($type) {
                            ClickType::Whatsapp => 'success',
                            ClickType::Phone => 'warning',
                            ClickType::Email => 'info',
                            ClickType::Cta => 'primary',
                            default => 'gray',
                        };
                    }),
                TextColumn::make('label')
                    ->label('Label Tombol')
                    ->placeholder('Tanpa label')
                    ->searchable(),
                TextColumn::make('clicks_count')
                    ->label('Jumlah Klik')
                    ->numeric()
                    ->sortable(),
            ])
            ->emptyStateHeading('Belum ada data klik')
            ->emptyStateDescription('Daftar tombol terpopuler akan muncul setelah pengunjung mengklik WhatsApp, telepon, atau tombol CTA.');
    }

    /**
     * Resolve a deterministic table key for grouped aggregate rows.
     *
     * @param  Model|array<string, mixed>  $record
     */
    public function getTableRecordKey(Model|array $record): string
    {
        if ($record instanceof Model) {
            return (string) ($record->getAttribute('id') ?? $record->getAttribute('label'));
        }

        return (string) ($record['id'] ?? $record['label'] ?? '');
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
