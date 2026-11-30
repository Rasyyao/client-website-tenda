<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\ClicksByTypeChart;
use App\Filament\Widgets\TopClicksTable;
use App\Filament\Widgets\TopPagesTable;
use App\Filament\Widgets\TrafficChart;
use App\Filament\Widgets\TrafficOverview;
use BackedEnum;
use Filament\Forms\Components\Select;
use Filament\Pages\Dashboard\Concerns\HasFiltersForm;
use Filament\Pages\Page;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class Statistics extends Page
{
    use HasFiltersForm;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static string|UnitEnum|null $navigationGroup = 'Laporan';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Statistik';

    protected static ?string $title = 'Statistik';

    protected string $view = 'filament.pages.statistics';

    public function filtersForm(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columnSpanFull()
                    ->columns(3)
                    ->schema([
                        Select::make('days')
                            ->label('Periode Laporan')
                            ->options([
                                '7' => '7 hari terakhir',
                                '30' => '30 hari terakhir',
                                '90' => '90 hari terakhir',
                            ])
                            ->default('30')
                            ->selectablePlaceholder(false)
                            ->helperText('Pilih rentang hari untuk seluruh ringkasan, grafik, dan tabel statistik.'),
                    ]),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                EmbeddedSchema::make('filtersForm'),
                Grid::make(2)
                    ->schema(fn (): array => $this->getWidgetsSchemaComponents([
                        TrafficOverview::class,
                        TrafficChart::class,
                        ClicksByTypeChart::class,
                        TopClicksTable::class,
                        TopPagesTable::class,
                    ])),
            ]);
    }
}
