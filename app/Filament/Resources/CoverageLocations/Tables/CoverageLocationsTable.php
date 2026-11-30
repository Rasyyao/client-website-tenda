<?php

namespace App\Filament\Resources\CoverageLocations\Tables;

use App\Models\CoverageLocation;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class CoverageLocationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultPaginationPageOption(25)
            ->defaultSort('sort_order')
            ->columns([
                TextColumn::make('name')
                    ->label('Nama Area')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('zone')
                    ->label('Zona')
                    ->badge()
                    ->color('gray')
                    ->formatStateUsing(fn (string $state): string => Str::title($state))
                    ->sortable(),
                IconColumn::make('is_hub')
                    ->label('Pusat')
                    ->boolean()
                    ->sortable(),
                TextColumn::make('label_position')
                    ->label('Posisi Label')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'above' => 'Di atas',
                        'below' => 'Di bawah',
                        'left' => 'Di kiri',
                        'right' => 'Di kanan',
                        default => $state,
                    }),
                ToggleColumn::make('is_active')
                    ->label('Aktif'),
            ])
            ->filters([
                SelectFilter::make('zone')
                    ->label('Zona')
                    ->options(function (): array {
                        return CoverageLocation::query()
                            ->distinct()
                            ->pluck('zone')
                            ->filter(static fn (mixed $value): bool => is_string($value) && $value !== '')
                            ->mapWithKeys(static fn (string $zone): array => [$zone => Str::title($zone)])
                            ->all();
                    }),
                TernaryFilter::make('is_hub')
                    ->label('Status Pusat')
                    ->trueLabel('Pusat Utama')
                    ->falseLabel('Area Sekitar'),
                TernaryFilter::make('is_active')
                    ->label('Status Aktif')
                    ->trueLabel('Aktif')
                    ->falseLabel('Nonaktif'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
