<?php

namespace App\Filament\Resources\Pages\Schemas\Content;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs\Tab;

class ServiceDetailContent
{
    /**
     * Build the section tabs for shared service detail page labels in website order.
     *
     * @return array<int, Tab>
     */
    public static function tabs(): array
    {
        return [
            self::galleryTab(),
            self::estimatorTab(),
            self::pricelistTab(),
            self::addonsTab(),
        ];
    }

    protected static function galleryTab(): Tab
    {
        return Tab::make('Navigasi & Galeri')
            ->schema([
                Section::make('Label Umum Halaman Detail Layanan')
                    ->description('Teks bersama yang digunakan di setiap halaman detail layanan (/layanan/{slug}).')
                    ->columns(2)
                    ->schema([
                        TextInput::make('content.breadcrumb_root')
                            ->label('Label Breadcrumb Awal')
                            ->placeholder('Layanan & Harga')
                            ->maxLength(100)
                            ->helperText('Teks tautan kembali paling kiri di navigasi breadcrumb atas halaman detail.'),
                        TextInput::make('content.gallery_photo_suffix')
                            ->label('Satuan Jumlah Foto')
                            ->placeholder('foto')
                            ->maxLength(50)
                            ->helperText('Kata setelah jumlah foto di galeri (contoh: "1 / 8 foto" dan "+4 foto").'),
                        TextInput::make('content.gallery_video_label')
                            ->label('Label Tombol Video Galeri')
                            ->placeholder('Video proses pasang · 00:48')
                            ->maxLength(120)
                            ->columnSpanFull()
                            ->helperText('Teks tombol video di pojok kiri bawah foto utama galeri produk.'),
                    ]),
            ]);
    }

    protected static function estimatorTab(): Tab
    {
        return Tab::make('Estimasi Cepat')
            ->schema([
                Section::make('Kotak Kalkulator Estimasi Cepat')
                    ->description('Label untuk kotak kalkulator harga di sisi kanan halaman detail setiap layanan.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('content.estimator.title')
                            ->label('Judul Kotak Estimasi')
                            ->placeholder('Estimasi cepat')
                            ->maxLength(100)
                            ->helperText('Judul di kiri atas kotak kalkulator estimasi harga.'),
                        TextInput::make('content.estimator.area_note')
                            ->label('Catatan Area')
                            ->placeholder('Area Tangerang & Purwokerto')
                            ->maxLength(150)
                            ->helperText('Catatan singkat di kanan atas kotak estimasi cepat.'),
                        TextInput::make('content.estimator.duration_label')
                            ->label('Label Pilihan Durasi')
                            ->placeholder('Durasi')
                            ->maxLength(80)
                            ->helperText('Label di atas tombol tambah/kurang jumlah hari sewa.'),
                        TextInput::make('content.estimator.total_label')
                            ->label('Label Estimasi Total')
                            ->placeholder('Estimasi total')
                            ->maxLength(80)
                            ->helperText('Teks di sisi kiri angka total estimasi harga.'),
                        TextInput::make('content.estimator.total_note')
                            ->label('Catatan di Bawah Total')
                            ->placeholder('Termasuk pasang & bongkar')
                            ->maxLength(150)
                            ->helperText('Keterangan kecil tepat di bawah label "Estimasi total".'),
                        TextInput::make('content.estimator.order_cta_label')
                            ->label('Label Tombol Pesan WhatsApp')
                            ->placeholder('Pesan via WhatsApp')
                            ->maxLength(100)
                            ->helperText('Teks tombol oranye utama di kotak estimasi cepat.'),
                        TextInput::make('content.estimator.pdf_cta_label')
                            ->label('Label Tombol PDF')
                            ->placeholder('PDF')
                            ->maxLength(60)
                            ->helperText('Teks tombol sekunder di samping tombol WhatsApp pada kotak estimasi.'),
                        TextInput::make('content.estimator.pdf_cta_url')
                            ->label('URL Tombol PDF')
                            ->placeholder('#')
                            ->maxLength(500)
                            ->helperText('Tautan berkas PDF katalog harga (isi "#" jika belum tersedia).'),
                    ]),
            ]);
    }

    protected static function pricelistTab(): Tab
    {
        return Tab::make('Daftar Harga')
            ->schema([
                Section::make('Header & Label Tabel Price List')
                    ->description('Mengatur teks judul, nama kolom harga, tombol baris, dan catatan bawah pada tabel harga di semua halaman detail layanan.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('content.pricelist.eyebrow')
                            ->label('Label Kecil (Eyebrow)')
                            ->placeholder('Price list')
                            ->maxLength(100)
                            ->helperText('Teks kecil di atas judul bagian tabel harga.'),
                        TextInput::make('content.pricelist.heading_prefix')
                            ->label('Awalan Judul Harga')
                            ->placeholder('Harga sewa')
                            ->maxLength(100)
                            ->helperText('Kata di depan nama layanan pada judul tabel (contoh: "Harga sewa Tenda Roder & Sarnafil.").'),
                        Textarea::make('content.pricelist.description')
                            ->label('Deskripsi Bagian Harga')
                            ->rows(3)
                            ->placeholder('Semua harga sudah termasuk pemasangan dan pembongkaran oleh kru kami...')
                            ->columnSpanFull()
                            ->helperText('Paragraf penjelasan tepat di bawah judul tabel harga.'),
                        TextInput::make('content.pricelist.daily_column')
                            ->label('Judul Kolom Harga Harian')
                            ->placeholder('Harga / hari')
                            ->maxLength(80)
                            ->helperText('Nama kolom tarif harian pada kepala tabel harga.'),
                        TextInput::make('content.pricelist.package_column')
                            ->label('Judul Kolom Paket 3 Hari')
                            ->placeholder('Paket 3 hari')
                            ->maxLength(80)
                            ->helperText('Nama kolom tarif paket pada kepala tabel harga.'),
                        TextInput::make('content.pricelist.popular_badge')
                            ->label('Lencana Item Populer')
                            ->placeholder('Paling dipilih')
                            ->maxLength(60)
                            ->helperText('Teks kapsul oranye di sebelah item harga yang ditandai populer.'),
                        TextInput::make('content.pricelist.contact_price_label')
                            ->label('Teks Harga Kosong')
                            ->placeholder('Hubungi kami')
                            ->maxLength(80)
                            ->helperText('Teks pengganti nominal rupiah ketika harga item dikosongkan.'),
                        TextInput::make('content.pricelist.order_label')
                            ->label('Label Tombol Pesan')
                            ->placeholder('Pesan')
                            ->maxLength(60)
                            ->helperText('Teks tombol WhatsApp pada baris yang memiliki harga tetap.'),
                        TextInput::make('content.pricelist.consult_label')
                            ->label('Label Tombol Konsultasi')
                            ->placeholder('Konsultasi')
                            ->maxLength(60)
                            ->helperText('Teks tombol WhatsApp pada baris yang harganya "Hubungi kami".'),
                        Repeater::make('content.pricelist.notes')
                            ->label('Catatan Centang di Bawah Tabel')
                            ->simple(
                                TextInput::make('note')
                                    ->required()
                                    ->placeholder('Termasuk pasang & bongkar')
                                    ->maxLength(200),
                            )
                            ->defaultItems(0)
                            ->reorderable()
                            ->addActionLabel('Tambah Catatan')
                            ->columnSpanFull()
                            ->helperText('Deretan poin bertanda centang di sisi kiri bawah tabel harga.'),
                        TextInput::make('content.pricelist.download_label')
                            ->label('Label Tautan Unduh Price List')
                            ->placeholder('Unduh price list lengkap (PDF)')
                            ->maxLength(120)
                            ->helperText('Teks tautan unduh PDF di sisi kanan bawah tabel harga.'),
                        TextInput::make('content.pricelist.download_url')
                            ->label('URL Unduh Price List (PDF)')
                            ->placeholder('#')
                            ->maxLength(500)
                            ->helperText('Tautan berkas PDF price list lengkap (isi "#" jika belum tersedia).'),
                    ]),
            ]);
    }

    protected static function addonsTab(): Tab
    {
        return Tab::make('Tambahan Opsional')
            ->schema([
                Section::make('Header Bagian Tambahan Opsional (Add-on)')
                    ->description('Tampil di bawah tabel harga pada layanan yang memiliki daftar item tambahan (add-on).')
                    ->columns(2)
                    ->schema([
                        TextInput::make('content.addons.heading')
                            ->label('Judul Bagian Add-on')
                            ->placeholder('Tambahan opsional')
                            ->maxLength(120)
                            ->helperText('Judul di kiri atas daftar kartu tambahan opsional.'),
                        TextInput::make('content.addons.subtitle')
                            ->label('Subjudul Bagian Add-on')
                            ->placeholder('Harga per hari, bisa ditambahkan ke ukuran mana pun')
                            ->maxLength(200)
                            ->helperText('Keterangan singkat di kanan atas daftar kartu tambahan opsional.'),
                    ]),
            ]);
    }
}
