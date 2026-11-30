<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Str;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Layanan')
                    ->columnSpanFull()
                    ->tabs([
                        self::infoTab(),
                        self::mediaTab(),
                        self::pricingTab(),
                        self::specsAndAddonsTab(),
                        self::seoTab(),
                    ]),
            ]);
    }

    protected static function infoTab(): Tab
    {
        return Tab::make('Info')
            ->icon(Heroicon::OutlinedInformationCircle)
            ->schema([
                Section::make('Identitas & Deskripsi Layanan')
                    ->description('Informasi dasar layanan yang tampil di Beranda, katalog /layanan, footer, dan halaman detail produk.')
                    ->columns(2)
                    ->schema([
                        Select::make('service_category_id')
                            ->label('Kategori Layanan')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->helperText('Menentukan pengelompokan filter di halaman Katalog Layanan & breadcrumb.'),
                        TextInput::make('name')
                            ->label('Nama Layanan')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Tenda Roder & Sarnafil')
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (string $operation, ?string $state, Set $set): void {
                                if ($operation !== 'create') {
                                    return;
                                }

                                $set('slug', Str::slug($state ?? ''));
                            })
                            ->helperText('Nama utama layanan (H1 di halaman detail & judul di carousel katalog).'),
                        TextInput::make('slug')
                            ->label('Slug URL')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->placeholder('tenda-roder')
                            ->helperText('Bagian alamat URL /layanan/{slug}. Harus unik untuk setiap layanan.'),
                        TextInput::make('short_name')
                            ->label('Nama Singkat')
                            ->maxLength(120)
                            ->placeholder('Tenda Roder & Event')
                            ->helperText('Label singkat yang tampil di daftar tab Beranda dan kolom Layanan pada footer.'),
                        TextInput::make('kicker')
                            ->label('Kicker / Sub-label')
                            ->maxLength(255)
                            ->placeholder('Tenda — Roder, Sarnafil & Dekorasi')
                            ->helperText('Teks kecil di atas nama layanan pada katalog dan halaman detail.'),
                        TextInput::make('badge')
                            ->label('Lencana Sorotan (Opsional)')
                            ->maxLength(80)
                            ->placeholder('Paling dicari')
                            ->helperText('Kapsul oranye kecil di kartu katalog dan samping kicker (kosongkan jika tidak perlu).'),
                        TextInput::make('summary')
                            ->label('Ringkasan Spesifikasi Singkat')
                            ->maxLength(255)
                            ->placeholder('sarnafil & roder bentang 10—40 m · termasuk pasang & bongkar')
                            ->columnSpanFull()
                            ->helperText('Tampil tepat di sebelah harga mulai pada carousel halaman Layanan & Harga.'),
                        Textarea::make('teaser')
                            ->label('Teaser Beranda')
                            ->rows(2)
                            ->placeholder('Tenda roder bentang lebar, sarnafil, hingga atap transparan...')
                            ->columnSpanFull()
                            ->helperText('Deskripsi singkat 1–2 kalimat yang tampil di kartu pratinjau Layanan pada Beranda.'),
                        Textarea::make('description')
                            ->label('Deskripsi Lengkap')
                            ->rows(4)
                            ->placeholder('Tenda roder bentang lebar tanpa tiang tengah hingga tenda sarnafil kerucut...')
                            ->columnSpanFull()
                            ->helperText('Paragraf penjelasan lengkap yang tampil di bawah judul pada halaman detail layanan.'),
                        Toggle::make('is_featured')
                            ->label('Layanan Unggulan')
                            ->default(false)
                            ->helperText('Tandai sebagai layanan unggulan utama perusahaan.'),
                        Toggle::make('is_active')
                            ->label('Aktif di Website')
                            ->default(true)
                            ->helperText('Nonaktifkan untuk menyembunyikan layanan ini dari website tanpa menghapus datanya.'),
                    ]),
            ]);
    }

    protected static function mediaTab(): Tab
    {
        return Tab::make('Media')
            ->icon(Heroicon::OutlinedPhoto)
            ->schema([
                Section::make('Foto Utama & Galeri Produk')
                    ->description('Foto utama tampil di Beranda dan kartu katalog; galeri tampil di sisi kiri halaman detail layanan.')
                    ->columns(2)
                    ->schema([
                        FileUpload::make('image')
                            ->label('Foto Utama')
                            ->image()
                            ->disk('public')
                            ->directory('uploads')
                            ->imageEditor()
                            ->live()
                            ->helperText('Foto utama layanan untuk kartu Beranda, carousel katalog, dan foto pertama jika galeri kosong.'),
                        TextInput::make('image_alt')
                            ->label('Teks Alt Foto Utama')
                            ->maxLength(255)
                            ->placeholder('Tenda roder putih bentang lebar terpasang di lapangan konser')
                            ->required(fn (Get $get): bool => filled($get('image')))
                            ->helperText('Wajib diisi bila foto utama diunggah. Digunakan untuk SEO gambar dan pembaca layar.'),
                        FileUpload::make('gallery')
                            ->label('Galeri Foto Detail')
                            ->image()
                            ->disk('public')
                            ->directory('uploads')
                            ->multiple()
                            ->reorderable()
                            ->appendFiles()
                            ->imageEditor()
                            ->columnSpanFull()
                            ->helperText('Kumpulan foto di galeri halaman detail layanan. Seret foto untuk mengatur urutannya.'),
                    ]),
            ]);
    }

    protected static function pricingTab(): Tab
    {
        return Tab::make('Harga')
            ->icon(Heroicon::OutlinedBanknotes)
            ->schema([
                Section::make('Ringkasan Harga Tampilan')
                    ->description('Angka harga mulai yang tampil di kartu Beranda dan carousel halaman Layanan & Harga.')
                    ->columns(3)
                    ->schema([
                        TextInput::make('starting_price')
                            ->label('Harga Mulai (Rupiah)')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->prefix('Rp')
                            ->placeholder('85000')
                            ->helperText('Angka bulat rupiah untuk tampilan "Mulai Rp ..." di katalog.'),
                        TextInput::make('unit')
                            ->label('Satuan Harga Mulai')
                            ->maxLength(50)
                            ->placeholder('m²')
                            ->helperText('Satuan di belakang harga mulai katalog (contoh: m², show, hari, m).'),
                        TextInput::make('show_price')
                            ->label('Teks Harga Kartu Beranda')
                            ->maxLength(100)
                            ->placeholder('Rp 85rb / m²')
                            ->helperText('Format ringkas di lencana putih kartu Beranda (contoh: "Rp 85rb / m²" atau "Rp 6,5 jt / show").'),
                    ]),
                Section::make('Judul Kolom & Filter Tabel Harga')
                    ->description('Menyesuaikan 3 judul kolom pertama serta tombol filter di atas tabel harga halaman detail layanan.')
                    ->columns(3)
                    ->schema([
                        TextInput::make('price_columns.0')
                            ->label('Judul Kolom 1')
                            ->maxLength(80)
                            ->default('Tipe & Ukuran')
                            ->placeholder('Tipe & Ukuran')
                            ->helperText('Nama kolom pertama (juga dipakai di dropdown Estimasi Cepat).'),
                        TextInput::make('price_columns.1')
                            ->label('Judul Kolom 2')
                            ->maxLength(80)
                            ->default('Luas')
                            ->placeholder('Luas / Daya / Fixture')
                            ->helperText('Nama kolom kedua di tabel harga (contoh: Luas, Daya, Kapasitas).'),
                        TextInput::make('price_columns.2')
                            ->label('Judul Kolom 3')
                            ->maxLength(80)
                            ->default('Kapasitas & Kegunaan')
                            ->placeholder('Kapasitas & Kegunaan')
                            ->helperText('Nama kolom ketiga di tabel harga.'),
                        Repeater::make('price_filters')
                            ->label('Tombol Filter Tabel Harga')
                            ->schema([
                                TextInput::make('key')
                                    ->label('Kode Grup')
                                    ->required()
                                    ->maxLength(50)
                                    ->placeholder('all / small / medium / festival')
                                    ->helperText('Gunakan "all" untuk tombol semua ukuran; kode lain dicocokkan dengan kolom Grup pada item harga.'),
                                TextInput::make('label')
                                    ->label('Label Tombol Filter')
                                    ->required()
                                    ->maxLength(100)
                                    ->placeholder('Semua ukuran')
                                    ->helperText('Teks tombol filter yang dilihat pengunjung di atas tabel harga.'),
                            ])
                            ->columns(2)
                            ->defaultItems(0)
                            ->reorderable()
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['label'] ?? null)
                            ->addActionLabel('Tambah Filter Harga')
                            ->columnSpanFull()
                            ->helperText('Opsional. Jika diisi, pengunjung bisa menyaring baris harga berdasarkan grup.'),
                    ]),
                Section::make('Daftar Item Harga')
                    ->description('Setiap baris di sini tampil di tabel Price List dan menjadi pilihan di kalkulator Estimasi Cepat.')
                    ->schema([
                        Repeater::make('priceItems')
                            ->label('Varian Ukuran / Paket')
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
                                    ->label('Nama Tipe / Ukuran / Paket')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Roder 20 × 30 m')
                                    ->helperText('Isi kolom pertama pada tabel harga dan pilihan Estimasi Cepat.'),
                                TextInput::make('area')
                                    ->label('Luas / Daya / Spesifikasi Singkat')
                                    ->maxLength(100)
                                    ->placeholder('600 m²')
                                    ->helperText('Isi kolom kedua pada tabel harga.'),
                                TextInput::make('capacity')
                                    ->label('Kapasitas & Kegunaan')
                                    ->maxLength(255)
                                    ->placeholder('± 1.200 orang · Konser, expo & wisuda')
                                    ->columnSpanFull()
                                    ->helperText('Isi kolom ketiga pada tabel harga.'),
                                TextInput::make('group')
                                    ->label('Grup Filter')
                                    ->maxLength(50)
                                    ->placeholder('small / medium / festival')
                                    ->datalist(function (Get $get): array {
                                        $filters = $get('../../price_filters');
                                        $keys = ['small', 'medium', 'festival'];

                                        if (is_array($filters)) {
                                            foreach ($filters as $filter) {
                                                $key = is_array($filter) ? ($filter['key'] ?? null) : null;

                                                if (is_string($key) && $key !== '' && $key !== 'all') {
                                                    $keys[] = $key;
                                                }
                                            }
                                        }

                                        return array_values(array_unique($keys));
                                    })
                                    ->helperText('Harus cocok dengan Kode Grup pada Tombol Filter di atas.'),
                                TextInput::make('unit')
                                    ->label('Satuan')
                                    ->maxLength(50)
                                    ->default('/hari')
                                    ->placeholder('/hari')
                                    ->helperText('Satuan tarif (contoh: /hari, /show).'),
                                TextInput::make('price')
                                    ->label('Harga Harian (Rupiah)')
                                    ->numeric()
                                    ->integer()
                                    ->prefix('Rp')
                                    ->minValue(0)
                                    ->nullable()
                                    ->placeholder('48000000')
                                    ->helperText('Angka bulat rupiah. Kosongkan = tampil "Hubungi kami".'),
                                TextInput::make('package_price')
                                    ->label('Harga Paket 3 Hari (Rupiah)')
                                    ->numeric()
                                    ->integer()
                                    ->prefix('Rp')
                                    ->minValue(0)
                                    ->nullable()
                                    ->placeholder('120000000')
                                    ->helperText('Opsional. Harga paket 3 hari; kosongkan = tampil "Hubungi kami".'),
                                TextInput::make('price_note')
                                    ->label('Catatan Harga (Opsional)')
                                    ->maxLength(255)
                                    ->placeholder('Minimal sewa atau keterangan tambahan')
                                    ->columnSpanFull()
                                    ->helperText('Catatan tambahan untuk item harga ini.'),
                                Toggle::make('is_popular')
                                    ->label('Paling Dipilih (Populer)')
                                    ->default(false)
                                    ->helperText('Menyorot baris ini dengan warna khusus dan lencana "Paling dipilih".'),
                                Toggle::make('is_negotiable')
                                    ->label('Harga Bisa Nego')
                                    ->default(false)
                                    ->helperText('Tandai bila tarif item ini bersifat estimasi / negosiasi.'),
                            ]),
                    ]),
            ]);
    }

    protected static function specsAndAddonsTab(): Tab
    {
        return Tab::make('Spesifikasi & Add-on')
            ->icon(Heroicon::OutlinedClipboardDocumentList)
            ->schema([
                Section::make('Tag & Info Ringkas')
                    ->description('Label pendek yang tampil pada kartu Beranda dan di bawah judul halaman detail.')
                    ->columns(2)
                    ->schema([
                        TagsInput::make('tags')
                            ->label('Tag Kartu Beranda')
                            ->reorderable()
                            ->placeholder('Ketik lalu tekan Enter (mis. Roder Bentang Lebar)')
                            ->helperText('Tampil sebagai kapsul kecil di atas tombol detail pada tab Layanan Beranda.'),
                        TagsInput::make('stats')
                            ->label('Ringkasan Fakta Detail')
                            ->reorderable()
                            ->placeholder('Ketik lalu tekan Enter (mis. 350+ konser & event)')
                            ->helperText('Tampil sebaris dipisahkan titik tepat di bawah judul besar halaman detail layanan.'),
                    ]),
                Section::make('Spesifikasi Teknis')
                    ->description('Kotak-kotak spesifikasi di halaman detail tepat di atas kalkulator Estimasi Cepat.')
                    ->schema([
                        Repeater::make('specifications')
                            ->label('Daftar Spesifikasi')
                            ->schema([
                                TextInput::make('label')
                                    ->label('Nama Spesifikasi')
                                    ->required()
                                    ->maxLength(120)
                                    ->placeholder('Bentang')
                                    ->helperText('Judul kecil di bagian atas kotak spesifikasi.'),
                                TextInput::make('value')
                                    ->label('Nilai Spesifikasi')
                                    ->required()
                                    ->maxLength(200)
                                    ->placeholder('5 — 40 m')
                                    ->helperText('Angka atau keterangan utama di dalam kotak spesifikasi.'),
                            ])
                            ->columns(2)
                            ->defaultItems(0)
                            ->reorderable()
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['label'] ?? null)
                            ->addActionLabel('Tambah Spesifikasi')
                            ->helperText('Disarankan 6 item agar tampil rapi dalam grid 3×2.'),
                    ]),
                Section::make('Tambahan Opsional (Add-on)')
                    ->description('Daftar perlengkapan tambahan yang tampil di bawah tabel harga halaman detail layanan.')
                    ->schema([
                        Repeater::make('addons')
                            ->label('Daftar Add-on')
                            ->schema([
                                TextInput::make('name')
                                    ->label('Nama Tambahan')
                                    ->required()
                                    ->maxLength(150)
                                    ->placeholder('AC standing')
                                    ->helperText('Nama perlengkapan tambahan yang ditawarkan.'),
                                TextInput::make('note')
                                    ->label('Keterangan Singkat')
                                    ->maxLength(200)
                                    ->placeholder('5 PK, termasuk operator')
                                    ->helperText('Detail singkat di bawah nama tambahan.'),
                                TextInput::make('price')
                                    ->label('Harga (Rupiah)')
                                    ->numeric()
                                    ->integer()
                                    ->prefix('Rp')
                                    ->minValue(0)
                                    ->nullable()
                                    ->placeholder('1500000')
                                    ->helperText('Harga per hari dalam rupiah bulat. Kosongkan jika sesuai penawaran.'),
                                TextInput::make('unit')
                                    ->label('Satuan')
                                    ->maxLength(50)
                                    ->placeholder('unit')
                                    ->helperText('Satuan di bawah harga (contoh: m, m², titik, unit).'),
                            ])
                            ->columns(2)
                            ->defaultItems(0)
                            ->reorderable()
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['name'] ?? null)
                            ->addActionLabel('Tambah Add-on')
                            ->helperText('Kosongkan jika layanan ini tidak memiliki tambahan opsional.'),
                    ]),
            ]);
    }

    protected static function seoTab(): Tab
    {
        return Tab::make('SEO')
            ->icon(Heroicon::OutlinedMagnifyingGlass)
            ->schema([
                Section::make('Metadata SEO Halaman Layanan')
                    ->description('Mengatur judul tab browser dan deskripsi pencarian Google untuk halaman /layanan/{slug}.')
                    ->schema([
                        TextInput::make('meta_title')
                            ->label('Judul SEO (Meta Title)')
                            ->maxLength(60)
                            ->live(debounce: 300)
                            ->placeholder('Kosongkan untuk memakai Nama Layanan')
                            ->hint(fn (?string $state): string => mb_strlen((string) $state).'/60 karakter')
                            ->hintColor(fn (?string $state): string => mb_strlen((string) $state) > 60 ? 'danger' : 'gray')
                            ->helperText('Tampil di tab browser dan judul hasil pencarian Google (maksimal 60 karakter).'),
                        Textarea::make('meta_description')
                            ->label('Deskripsi SEO (Meta Description)')
                            ->rows(3)
                            ->maxLength(500)
                            ->live(debounce: 300)
                            ->placeholder('Kosongkan untuk memakai Deskripsi Lengkap')
                            ->hint(fn (?string $state): string => mb_strlen((string) $state).'/160 karakter')
                            ->hintColor(fn (?string $state): string => mb_strlen((string) $state) > 160 ? 'warning' : 'gray')
                            ->helperText('Cuplikan halaman di bawah judul hasil pencarian Google (disarankan maksimal 160 karakter).'),
                    ]),
            ]);
    }
}
