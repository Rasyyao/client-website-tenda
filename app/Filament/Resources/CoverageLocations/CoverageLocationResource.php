<?php

namespace App\Filament\Resources\CoverageLocations;

use App\Filament\Resources\CoverageLocations\Pages\CreateCoverageLocation;
use App\Filament\Resources\CoverageLocations\Pages\EditCoverageLocation;
use App\Filament\Resources\CoverageLocations\Pages\ListCoverageLocations;
use App\Filament\Resources\CoverageLocations\Schemas\CoverageLocationForm;
use App\Filament\Resources\CoverageLocations\Tables\CoverageLocationsTable;
use App\Models\CoverageLocation;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class CoverageLocationResource extends Resource
{
    protected static ?string $model = CoverageLocation::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedMapPin;

    protected static string|UnitEnum|null $navigationGroup = 'Portofolio';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'Area Layanan';

    protected static ?string $pluralModelLabel = 'Area Layanan';

    protected static ?string $navigationLabel = 'Area Layanan';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return CoverageLocationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CoverageLocationsTable::configure($table);
    }

    /**
     * @return array<int, class-string>
     */
    public static function getRelations(): array
    {
        return [];
    }

    /**
     * @return array<string, mixed>
     */
    public static function getPages(): array
    {
        return [
            'index' => ListCoverageLocations::route('/'),
            'create' => CreateCoverageLocation::route('/create'),
            'edit' => EditCoverageLocation::route('/{record}/edit'),
        ];
    }
}
