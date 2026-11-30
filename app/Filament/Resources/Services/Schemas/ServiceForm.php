<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Unique;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Layanan')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Info')
                            ->columns(2)
                            ->schema([
                                Select::make('service_category_id')
                                    ->label('Kategori Layanan')
                                    ->relationship('category', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->helperText('Pilih kategori yang menaungi layanan ini.'),
                                TextInput::make('name')
                                    ->label('Nama Layanan')
                                    ->required()
                                    ->maxLength(255)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (string $operation, ?string $state, Set $set): void {
                                        if ($operation !== 'create') {
                                            return;
                                        }

                                        $set('slug', Str::slug($state ?? ''));
                                    })
                                    ->helperText('Nama layanan yang tampil sebagai judul di website.'),
                                TextInput::make('slug')
                                    ->label('Slug URL')
                                    ->required()
                                    ->maxLength(255)
                                    ->unique(
                                        ignoreRecord: true,
                                        modifyRuleUsing: fn (Unique $rule, Get $get): Unique => $rule->where(
                                            'service_category_id',
                                            $get('service_category_id'),
                                        ),
                                    )
                                    ->helperText('Mengubah slug akan mengubah alamat URL layanan dan harus unik dalam satu kategori.'),
                                Textarea::make('excerpt')
                                    ->label('Ringkasan')
                                    ->rows(3)
                                    ->columnSpanFull()
                                    ->helperText('Ringkasan singkat yang muncul di daftar layanan.'),
                                RichEditor::make('description')
                                    ->label('Deskripsi Lengkap')
                                    ->columnSpanFull()
                                    ->helperText('Detail lengkap layanan, keunggulan, dan cakupan teknis.'),
                                Toggle::make('is_featured')
                                    ->label('Layanan Unggulan')
                                    ->default(false)
                                    ->helperText('Tampilkan di bagian layanan unggulan beranda.'),
                                Toggle::make('is_active')
                                    ->label('Aktif')
                                    ->default(true)
                                    ->helperText('Nonaktifkan jika layanan sedang tidak ditawarkan.'),
                            ]),
                        Tab::make('Spesifikasi')
                            ->schema([
                                Repeater::make('specifications')
                                    ->label('Spesifikasi Teknis')
                                    ->schema([
                                        TextInput::make('label')
                                            ->label('Nama Spesifikasi')
                                            ->required()
                                            ->maxLength(255),
                                        TextInput::make('value')
                                            ->label('Nilai')
                                            ->required()
                                            ->maxLength(255),
                                    ])
                                    ->columns(2)
                                    ->defaultItems(0)
                                    ->reorderable()
                                    ->collapsible()
                                    ->itemLabel(fn (array $state): ?string => $state['label'] ?? null)
                                    ->addActionLabel('Tambah Spesifikasi')
                                    ->helperText('Daftar spesifikasi teknis seperti ukuran bentang, bahan rangka, atau waktu pasang.'),
                            ]),
                        Tab::make('Harga')
                            ->schema([
                                Repeater::make('priceItems')
                                    ->label('Daftar Harga')
                                    ->relationship('priceItems')
                                    ->orderColumn('sort_order')
                                    ->reorderable()
                                    ->collapsible()
                                    ->defaultItems(0)
                                    ->itemLabel(fn (array $state): ?string => $state['label'] ?? null)
                                    ->addActionLabel('Tambah Item Harga')
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('label')
                                            ->label('Paket / Ukuran')
                                            ->required()
                                            ->maxLength(255)
                                            ->helperText('Contoh: Ukuran 5×5 m atau Paket Standar.'),
                                        TextInput::make('price')
                                            ->label('Harga')
                                            ->numeric()
                                            ->integer()
                                            ->prefix('Rp')
                                            ->minValue(0)
                                            ->required()
                                            ->helperText('Masukkan angka rupiah bulat tanpa titik atau koma.'),
                                        TextInput::make('unit')
                                            ->label('Satuan')
                                            ->maxLength(50)
                                            ->placeholder('/hari')
                                            ->helperText('Contoh: /hari, /unit, /show, atau /m².'),
                                        TextInput::make('price_note')
                                            ->label('Catatan Harga')
                                            ->maxLength(255)
                                            ->helperText('Contoh: Belum termasuk ongkir atau minimal sewa.'),
                                        Toggle::make('is_negotiable')
                                            ->label('Harga Bisa Nego')
                                            ->default(false)
                                            ->helperText('Aktifkan jika harga bersifat estimasi dan dapat dinegosiasikan.'),
                                    ]),
                            ]),
                    ]),
            ]);
    }
}
