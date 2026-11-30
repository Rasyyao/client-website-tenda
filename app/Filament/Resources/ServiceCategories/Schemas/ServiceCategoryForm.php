<?php

namespace App\Filament\Resources\ServiceCategories\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ServiceCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Kategori Layanan')
                    ->description('Kategori tampil sebagai tombol filter di halaman Layanan & Harga serta pada breadcrumb halaman detail layanan.')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Kategori')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Tenda')
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (string $operation, ?string $state, Set $set): void {
                                if ($operation !== 'create') {
                                    return;
                                }

                                $set('slug', Str::slug($state ?? ''));
                            })
                            ->helperText('Nama kategori yang tampil di barisan tombol filter katalog layanan.'),
                        TextInput::make('slug')
                            ->label('Slug Kategori')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->placeholder('tenda')
                            ->helperText('Kode unik huruf kecil tanpa spasi untuk filter kategori.'),
                        Textarea::make('short_description')
                            ->label('Deskripsi Singkat')
                            ->rows(2)
                            ->maxLength(255)
                            ->placeholder('Tenda roder bentang lebar, sarnafil kerucut, dan tenda dekorasi.')
                            ->columnSpanFull()
                            ->helperText('Ringkasan singkat cakupan peralatan di dalam kategori ini.'),
                        Toggle::make('is_active')
                            ->label('Aktif di Website')
                            ->default(true)
                            ->helperText('Nonaktifkan untuk menyembunyikan tombol filter kategori ini di halaman katalog.'),
                    ]),
            ]);
    }
}
