<?php

namespace App\Filament\Resources\CoverageLocations\Schemas;

use App\Filament\Forms\Components\CoverageMapPicker;
use App\Models\CoverageLocation;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class CoverageLocationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Area Layanan')
                    ->description('Setiap lokasi aktif tampil sebagai titik pin di peta interaktif Jangkauan Layanan pada Beranda.')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Kota / Area')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Purwokerto')
                            ->helperText('Nama wilayah yang tampil pada label pin peta dan daftar area di ponsel.'),
                        TextInput::make('zone')
                            ->label('Zona Wilayah Pusat')
                            ->required()
                            ->maxLength(50)
                            ->placeholder('tangerang atau purwokerto')
                            ->datalist(function (): array {
                                $existing = CoverageLocation::query()
                                    ->distinct()
                                    ->pluck('zone')
                                    ->filter(static fn (mixed $value): bool => is_string($value) && $value !== '')
                                    ->all();

                                return array_values(array_unique([
                                    'tangerang',
                                    'purwokerto',
                                    ...$existing,
                                ]));
                            })
                            ->helperText('Mengelompokkan titik ini ke pusat operasional tertentu. Pilih yang sudah ada atau ketik nama zona baru.'),
                        Toggle::make('is_hub')
                            ->label('Titik Pusat (Hub Utama)')
                            ->default(false)
                            ->live()
                            ->helperText('Aktifkan jika lokasi ini merupakan gudang/pusat operasional utama (tampil dengan pin oranye berdenyut).'),
                        Toggle::make('is_active')
                            ->label('Tampilkan di Peta')
                            ->default(true)
                            ->helperText('Nonaktifkan untuk menyembunyikan titik ini dari peta Jangkauan Layanan.'),
                    ]),
                Section::make('Alamat kantor / gudang')
                    ->description('Khusus titik pusat. Dipakai Google untuk menampilkan bisnis di pencarian lokal & Maps — samakan persis dengan alamat di Google Business Profile.')
                    ->columns(2)
                    ->columnSpanFull()
                    ->visible(fn (Get $get): bool => (bool) $get('is_hub'))
                    ->schema([
                        TextInput::make('street_address')
                            ->label('Alamat Jalan')
                            ->maxLength(255)
                            ->placeholder('Jl. Raya Serang No. 12, Cikupa')
                            ->columnSpanFull()
                            ->helperText('Nama jalan, nomor, dan kecamatan.'),
                        TextInput::make('region')
                            ->label('Provinsi')
                            ->maxLength(100)
                            ->placeholder('Banten'),
                        TextInput::make('postal_code')
                            ->label('Kode Pos')
                            ->maxLength(10)
                            ->placeholder('15710'),
                        TextInput::make('latitude')
                            ->label('Latitude')
                            ->numeric()
                            ->minValue(-90)
                            ->maxValue(90)
                            ->placeholder('-6.2275')
                            ->helperText('Klik kanan titik lokasi di Google Maps, lalu salin angka pertama.'),
                        TextInput::make('longitude')
                            ->label('Longitude')
                            ->numeric()
                            ->minValue(-180)
                            ->maxValue(180)
                            ->placeholder('106.5161')
                            ->helperText('Angka kedua dari koordinat Google Maps.'),
                        TextInput::make('maps_url')
                            ->label('Tautan Google Maps')
                            ->url()
                            ->maxLength(500)
                            ->placeholder('https://maps.app.goo.gl/...')
                            ->columnSpanFull()
                            ->helperText('Tautan "Bagikan" dari profil bisnis di Google Maps.'),
                    ]),
                Section::make('Posisi di peta')
                    ->description('Klik peta untuk menaruh pin, atau tempel koordinat dari Google Maps. Angka X/Y di bawah terisi otomatis.')
                    ->columns(3)
                    ->columnSpanFull()
                    ->schema([
                        CoverageMapPicker::make('map_picker')
                            ->hiddenLabel()
                            ->columnSpanFull(),
                        TextInput::make('pin_x')
                            ->label('Koordinat X (0–1280)')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(1280)
                            ->step(0.5)
                            ->required()
                            ->default(500)
                            ->placeholder('577.5')
                            ->helperText('Terisi otomatis saat peta diklik. Kiri (0) ke kanan (1280).'),
                        TextInput::make('pin_y')
                            ->label('Koordinat Y (0–560)')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(560)
                            ->step(0.5)
                            ->required()
                            ->default(300)
                            ->placeholder('330.5')
                            ->helperText('Terisi otomatis saat peta diklik. Atas (0) ke bawah (560).'),
                        Select::make('label_position')
                            ->label('Posisi Label Pin')
                            ->required()
                            ->default('above')
                            ->options([
                                'above' => 'Di atas pin',
                                'below' => 'Di bawah pin',
                                'left' => 'Di kiri pin',
                                'right' => 'Di kanan pin',
                            ])
                            ->helperText('Arah penempatan kapsul nama kota agar tidak bertumpuk dengan pin lain.'),
                    ]),
            ]);
    }
}
