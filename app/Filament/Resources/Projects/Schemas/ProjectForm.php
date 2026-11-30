<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Dokumentasi Proyek')
                    ->description('Proyek aktif tampil di galeri horizontal bagian Dokumentasi Proyek pada Beranda.')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('title')
                            ->label('Judul Proyek')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Festival Musik & Konser Malam')
                            ->helperText('Nama acara yang tampil di bawah foto proyek pada galeri Beranda.'),
                        TextInput::make('year')
                            ->label('Tahun Pelaksanaan')
                            ->numeric()
                            ->integer()
                            ->minValue(2000)
                            ->maxValue(2100)
                            ->required()
                            ->default((int) now()->year)
                            ->placeholder('2026')
                            ->helperText('Tampil pada lencana putih di pojok kiri atas foto proyek.'),
                        TextInput::make('meta')
                            ->label('Lokasi & Peralatan Terpasang')
                            ->maxLength(255)
                            ->placeholder('Purwokerto · Tenda Roder + Stage + Lighting')
                            ->columnSpanFull()
                            ->helperText('Keterangan singkat kota dan jenis peralatan yang tampil tepat di bawah judul proyek.'),
                        FileUpload::make('image')
                            ->label('Foto Proyek')
                            ->image()
                            ->disk('public')
                            ->directory('uploads')
                            ->imageEditor()
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->helperText('Foto dokumentasi asli dari lokasi acara (disarankan foto beresolusi tinggi).'),
                        TextInput::make('image_alt')
                            ->label('Teks Alt Foto')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Panggung konser malam dengan tenda roder dan tata cahaya')
                            ->helperText('Wajib diisi untuk SEO gambar dan aksesibilitas pembaca layar.'),
                        Toggle::make('is_active')
                            ->label('Tampilkan di Website')
                            ->default(true)
                            ->columnSpanFull()
                            ->helperText('Nonaktifkan untuk menyembunyikan proyek ini dari galeri Beranda.'),
                    ]),
            ]);
    }
}
