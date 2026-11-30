<?php

namespace App\Filament\Resources\ServiceCategories\Schemas;

use Filament\Forms\Components\RichEditor;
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
                Section::make('Informasi Kategori')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Kategori')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (string $operation, ?string $state, Set $set): void {
                                if ($operation !== 'create') {
                                    return;
                                }

                                $set('slug', Str::slug($state ?? ''));
                            })
                            ->helperText('Nama kategori layanan yang tampil di menu dan halaman daftar layanan.'),
                        TextInput::make('slug')
                            ->label('Slug URL')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->helperText('Mengubah slug akan mengubah alamat URL kategori dan memerlukan pengalihan (redirect).'),
                        TextInput::make('short_description')
                            ->label('Deskripsi Singkat')
                            ->maxLength(255)
                            ->helperText('Ringkasan singkat satu baris untuk kartu kategori.'),
                        TextInput::make('icon')
                            ->label('Nama Ikon')
                            ->maxLength(255)
                            ->helperText('Opsional, nama ikon Heroicon untuk tampilan kategori.'),
                        RichEditor::make('description')
                            ->label('Deskripsi Lengkap')
                            ->columnSpanFull()
                            ->helperText('Penjelasan lengkap kategori layanan untuk halaman kategori.'),
                        Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true)
                            ->helperText('Nonaktifkan jika kategori belum ingin ditampilkan di website.'),
                    ]),
            ]);
    }
}
