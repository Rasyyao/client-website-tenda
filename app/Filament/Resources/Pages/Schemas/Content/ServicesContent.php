<?php

namespace App\Filament\Resources\Pages\Schemas\Content;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs\Tab;

class ServicesContent
{
    /**
     * Build the section tabs for the services page in the exact order shown on the website.
     *
     * @return array<int, Tab>
     */
    public static function tabs(): array
    {
        return [
            self::heroTab(),
            self::catalogTab(),
            self::flowTab(),
            self::benefitsTab(),
        ];
    }

    /**
     * Icon choices supported by the public site icon component.
     *
     * @return array<string, string>
     */
    protected static function iconOptions(): array
    {
        return [
            'chat' => 'Chat / Konsultasi',
            'pin' => 'Pin Lokasi / Survei',
            'file' => 'Dokumen / Kontrak',
            'truck' => 'Truk / Pengiriman',
            'tent' => 'Tenda / Acara',
            'box' => 'Kotak / Alat Sendiri',
            'hammer' => 'Palu / Pemasangan',
            'shield' => 'Perisai / Keamanan',
            'clock' => 'Jam / Standby',
            'card' => 'Kartu / Asuransi',
            'check' => 'Centang',
            'star' => 'Bintang',
            'sparkle' => 'Kilau',
        ];
    }

    protected static function heroTab(): Tab
    {
        return Tab::make('Hero')
            ->schema([
                Section::make('Banner Atas Halaman Layanan & Harga')
                    ->description('Tampil paling atas saat pengunjung membuka halaman /layanan.')
                    ->columns(2)
                    ->schema([
                        FileUpload::make('content.hero.image')
                            ->label('Foto Latar Hero')
                            ->image()
                            ->disk('public')
                            ->directory('uploads')
                            ->imageEditor()
                            ->helperText('Foto latar penuh di bagian atas halaman Layanan & Harga.'),
                        TextInput::make('content.hero.image_alt')
                            ->label('Teks Alt Foto Latar')
                            ->placeholder('Penonton konser dengan sorotan lampu panggung oranye')
                            ->maxLength(255)
                            ->helperText('Deskripsi isi foto latar untuk SEO dan aksesibilitas.'),
                        TextInput::make('content.hero.badge')
                            ->label('Lencana Atas')
                            ->placeholder('Katalog sewa 2026 · Tenda & 7 kategori perlengkapan event')
                            ->maxLength(255)
                            ->columnSpanFull()
                            ->helperText('Teks kecil di dalam kapsul tepat di atas judul utama halaman.'),
                        Textarea::make('content.hero.title')
                            ->label('Judul Utama (H1)')
                            ->rows(2)
                            ->placeholder('Layanan [[&]] Harga')
                            ->columnSpanFull()
                            ->helperText('Judul besar di tengah Hero halaman Layanan. Mendukung [[oranye]], **gelap**, dan Enter.'),
                        Textarea::make('content.hero.subtitle')
                            ->label('Subjudul Pengantar')
                            ->rows(3)
                            ->placeholder('Mulai dari sewa tenda roder & sarnafil untuk berbagai acara...')
                            ->columnSpanFull()
                            ->helperText('Deskripsi singkat di bawah judul utama halaman Layanan & Harga.'),
                        TextInput::make('content.hero.primary_cta_label')
                            ->label('Label Tombol Utama')
                            ->placeholder('Lihat Katalog')
                            ->maxLength(100)
                            ->helperText('Teks tombol oranye yang menggulir langsung ke bagian Katalog.'),
                        TextInput::make('content.hero.secondary_cta_label')
                            ->label('Label Tombol Sekunder')
                            ->placeholder('Unduh Price List (PDF)')
                            ->maxLength(120)
                            ->helperText('Teks tombol transparan di samping tombol utama (misalnya untuk unduh PDF).'),
                        TextInput::make('content.hero.secondary_cta_url')
                            ->label('URL Tombol Sekunder')
                            ->placeholder('#')
                            ->maxLength(500)
                            ->columnSpanFull()
                            ->helperText('Tautan berkas PDF atau halaman tujuan tombol sekunder (isi "#" jika belum tersedia).'),
                        TextInput::make('content.hero.left_note')
                            ->label('Catatan Kiri Bawah')
                            ->placeholder('Termasuk pasang & bongkar')
                            ->maxLength(150)
                            ->helperText('Teks singkat di pojok kiri bawah banner Hero.'),
                        TextInput::make('content.hero.right_note')
                            ->label('Catatan Kanan Bawah')
                            ->placeholder('Tangerang & Purwokerto · gratis transport')
                            ->maxLength(150)
                            ->helperText('Teks singkat di pojok kanan bawah banner Hero.'),
                        TextInput::make('content.hero.scroll_label')
                            ->label('Label Petunjuk Scroll')
                            ->placeholder('Scroll ke katalog')
                            ->maxLength(100)
                            ->columnSpanFull()
                            ->helperText('Teks kecil di bawah ikon scroll pada bagian tengah bawah Hero.'),
                    ]),
            ]);
    }

    protected static function catalogTab(): Tab
    {
        return Tab::make('Katalog Sewa')
            ->schema([
                Section::make('Bagian Katalog Produk (01)')
                    ->description('Mengatur judul dan label tombol pada carousel katalog layanan. Item produknya dikelola di menu Layanan & Harga → Layanan.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('content.catalog.eyebrow')
                            ->label('Label Kecil (Eyebrow)')
                            ->placeholder('Katalog sewa')
                            ->maxLength(100)
                            ->helperText('Teks kecil di atas judul bagian Katalog.'),
                        TextInput::make('content.catalog.all_filter_label')
                            ->label('Label Filter "Semua"')
                            ->placeholder('Semua')
                            ->maxLength(50)
                            ->helperText('Teks tombol filter pertama untuk menampilkan seluruh kategori layanan.'),
                        Textarea::make('content.catalog.heading')
                            ->label('Judul Bagian')
                            ->rows(2)
                            ->placeholder('Pilih tenda & alat untuk acara Anda.')
                            ->columnSpanFull()
                            ->helperText('Judul besar di atas barisan filter kategori katalog. Mendukung [[oranye]], **gelap**, dan Enter.'),
                        TextInput::make('content.catalog.starting_prefix')
                            ->label('Awalan Harga Mulai')
                            ->placeholder('Mulai')
                            ->maxLength(50)
                            ->helperText('Kata sebelum nominal harga di bawah nama layanan yang sedang dipilih.'),
                        TextInput::make('content.catalog.whatsapp_cta_label')
                            ->label('Label Tombol WhatsApp')
                            ->placeholder('Tanya via WhatsApp')
                            ->maxLength(100)
                            ->helperText('Teks tombol oranye di bawah detail layanan terpilih.'),
                        TextInput::make('content.catalog.detail_cta_label')
                            ->label('Label Tombol Lihat Spesifikasi')
                            ->placeholder('Lihat spesifikasi')
                            ->maxLength(100)
                            ->columnSpanFull()
                            ->helperText('Teks tombol garis tepi di sebelah tombol WhatsApp menuju halaman detail layanan.'),
                        TextInput::make('content.catalog.price_list_heading')
                            ->label('Judul Daftar Harga Ringkas')
                            ->placeholder('Daftar harga semua layanan')
                            ->maxLength(100)
                            ->columnSpanFull()
                            ->helperText('Judul daftar tautan semua layanan beserta harga mulai, tepat di bawah katalog.'),
                    ]),
            ]);
    }

    protected static function flowTab(): Tab
    {
        return Tab::make('Alur Pemesanan')
            ->schema([
                Section::make('Bagian Alur Pemesanan (02)')
                    ->description('Menjelaskan langkah-langkah pemesanan dari konsultasi awal hingga acara selesai.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('content.flow.eyebrow')
                            ->label('Label Kecil (Eyebrow)')
                            ->placeholder('Alur pemesanan')
                            ->maxLength(100)
                            ->helperText('Teks kecil di atas judul bagian Alur Pemesanan.'),
                        TextInput::make('content.flow.banner_cta_label')
                            ->label('Label Tombol Banner Bawah')
                            ->placeholder('Mulai langkah 01')
                            ->maxLength(100)
                            ->helperText('Teks tombol WhatsApp di kotak ajakan bagian bawah Alur Pemesanan.'),
                        Textarea::make('content.flow.heading')
                            ->label('Judul Bagian')
                            ->rows(2)
                            ->placeholder("Dari chat sampai\ntenda & panggung berdiri.")
                            ->columnSpanFull()
                            ->helperText('Judul besar bagian Alur Pemesanan. Mendukung [[oranye]], **gelap**, dan Enter.'),
                        Textarea::make('content.flow.description')
                            ->label('Deskripsi Bagian')
                            ->rows(3)
                            ->placeholder('Lima langkah sederhana. Rata-rata klien kami hanya butuh 3—5 hari...')
                            ->columnSpanFull()
                            ->helperText('Paragraf penjelasan di sisi kanan judul Alur Pemesanan.'),
                        Repeater::make('content.flow.steps')
                            ->label('Daftar Langkah Pemesanan')
                            ->schema([
                                Select::make('icon')
                                    ->label('Ikon')
                                    ->options(self::iconOptions())
                                    ->required()
                                    ->default('chat')
                                    ->helperText('Ikon yang muncul di kotak langkah.'),
                                TextInput::make('when')
                                    ->label('Estimasi Waktu')
                                    ->required()
                                    ->placeholder('Hari ini')
                                    ->maxLength(60)
                                    ->helperText('Label waktu di dalam kapsul (contoh: "Hari ini", "1 — 2 hari", "H-2 / H-1").'),
                                TextInput::make('title')
                                    ->label('Judul Langkah')
                                    ->required()
                                    ->placeholder('Konsultasi via WhatsApp')
                                    ->maxLength(120)
                                    ->columnSpanFull()
                                    ->helperText('Nama singkat tahapan pemesanan.'),
                                Textarea::make('text')
                                    ->label('Penjelasan Langkah')
                                    ->required()
                                    ->rows(2)
                                    ->placeholder('Kirim tanggal, jenis acara, lokasi venue, serta kebutuhan tenda dan alat.')
                                    ->columnSpanFull()
                                    ->helperText('Uraian singkat apa yang dilakukan di tahapan ini.'),
                            ])
                            ->columns(2)
                            ->defaultItems(0)
                            ->reorderable()
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? null)
                            ->addActionLabel('Tambah Langkah')
                            ->columnSpanFull()
                            ->helperText('Tahapan berurutan yang tampil sebagai garis waktu (disarankan 5 langkah).'),
                        Textarea::make('content.flow.banner_text')
                            ->label('Teks Banner Ajakan Bawah')
                            ->rows(2)
                            ->placeholder('Siap mulai? Langkah pertama cukup satu chat — kami balas di jam kerja dalam 15 menit.')
                            ->columnSpanFull()
                            ->helperText('Kalimat ajakan di kotak panjang tepat di bawah daftar langkah.'),
                    ]),
            ]);
    }

    protected static function benefitsTab(): Tab
    {
        return Tab::make('Keuntungan Sewa')
            ->schema([
                Section::make('Bagian Keuntungan Sewa (Kartu Gelap)')
                    ->description('Daftar keunggulan layanan yang tampil pada kotak hitam di bagian bawah halaman Layanan & Harga.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('content.benefits.eyebrow')
                            ->label('Label Kecil (Eyebrow)')
                            ->placeholder('Keuntungan sewa di kami')
                            ->maxLength(100)
                            ->columnSpanFull()
                            ->helperText('Teks kecil di atas judul kotak hitam Keuntungan Sewa.'),
                        Textarea::make('content.benefits.heading')
                            ->label('Judul Bagian')
                            ->rows(2)
                            ->placeholder("Yang Anda dapat\ndi setiap sewa.")
                            ->columnSpanFull()
                            ->helperText('Judul besar di bagian kiri kotak hitam. Mendukung [[oranye]], **gelap**, dan Enter.'),
                        Textarea::make('content.benefits.description')
                            ->label('Deskripsi Bagian')
                            ->rows(3)
                            ->placeholder('Semua sudah termasuk dalam harga sewa — tanpa biaya tersembunyi, tanpa sub-vendor.')
                            ->columnSpanFull()
                            ->helperText('Teks ringkas di kanan judul kotak hitam Keuntungan Sewa.'),
                        Repeater::make('content.benefits.items')
                            ->label('Daftar Keuntungan')
                            ->schema([
                                Select::make('icon')
                                    ->label('Ikon')
                                    ->options(self::iconOptions())
                                    ->required()
                                    ->default('box')
                                    ->helperText('Ikon di kotak oranye kecil pada setiap poin keunggulan.'),
                                TextInput::make('title')
                                    ->label('Judul Keuntungan')
                                    ->required()
                                    ->placeholder('Alat milik sendiri')
                                    ->maxLength(120)
                                    ->helperText('Judul poin keunggulan.'),
                                Textarea::make('text')
                                    ->label('Penjelasan')
                                    ->required()
                                    ->rows(2)
                                    ->placeholder('Tanpa sub-vendor — jadwal, stok, dan kualitas alat kami kendalikan sendiri.')
                                    ->columnSpanFull()
                                    ->helperText('Penjelasan singkat di bawah judul poin keunggulan.'),
                            ])
                            ->columns(2)
                            ->defaultItems(0)
                            ->reorderable()
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? null)
                            ->addActionLabel('Tambah Keuntungan')
                            ->columnSpanFull()
                            ->helperText('Daftar kartu keunggulan yang tampil berjajar 3 kolom di layar lebar.'),
                    ]),
            ]);
    }
}
