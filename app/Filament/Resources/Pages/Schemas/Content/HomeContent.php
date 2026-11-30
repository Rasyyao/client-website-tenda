<?php

namespace App\Filament\Resources\Pages\Schemas\Content;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs\Tab;

class HomeContent
{
    /**
     * Build the section tabs for the home page in the exact order shown on the website.
     *
     * @return array<int, Tab>
     */
    public static function tabs(): array
    {
        return [
            self::heroTab(),
            self::introTab(),
            self::projectsTab(),
            self::servicesTab(),
            self::coverageTab(),
        ];
    }

    protected static function heroTab(): Tab
    {
        return Tab::make('Hero')
            ->schema([
                Section::make('Judul & Ajakan Utama')
                    ->description('Tampil paling atas saat pengunjung pertama kali membuka Beranda.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('content.hero.badge')
                            ->label('Lencana Atas')
                            ->placeholder('Sewa tenda & produksi event — spesialis konser sejak 2012')
                            ->maxLength(255)
                            ->columnSpanFull()
                            ->helperText('Teks kecil di dalam kapsul tepat di atas judul utama Beranda.'),
                        Textarea::make('content.hero.title')
                            ->label('Judul Utama (H1)')
                            ->rows(3)
                            ->placeholder("Dari tenda acara\nhingga panggung\n[[konser besar.]]")
                            ->columnSpanFull()
                            ->helperText('Judul besar di bagian Hero Beranda. Gunakan [[teks]] untuk warna oranye dan Enter untuk pindah baris.'),
                        Textarea::make('content.hero.subtitle')
                            ->label('Subjudul Pengantar')
                            ->rows(3)
                            ->placeholder('Sewa tenda roder, sarnafil, dan dekorasi untuk berbagai skala acara...')
                            ->columnSpanFull()
                            ->helperText('Paragraf pengantar di sisi kanan Hero di atas tombol aksi.'),
                        TextInput::make('content.hero.primary_cta_label')
                            ->label('Label Tombol Utama (WhatsApp)')
                            ->placeholder('Konsultasi Gratis')
                            ->maxLength(100)
                            ->helperText('Teks tombol putih utama di sisi kanan Hero yang membuka chat WhatsApp.'),
                        TextInput::make('content.hero.secondary_cta_label')
                            ->label('Label Tombol Sekunder')
                            ->placeholder('Lihat Layanan')
                            ->maxLength(100)
                            ->helperText('Teks tombol transparan di sebelah tombol utama menuju halaman Layanan & Harga.'),
                    ]),
                Section::make('Gambar Latar Hero')
                    ->description('Foto latar penuh di bagian Hero Beranda.')
                    ->columns(2)
                    ->schema([
                        FileUpload::make('content.hero.background_image')
                            ->label('Foto Latar Hero')
                            ->image()
                            ->disk('public')
                            ->directory('uploads')
                            ->imageEditor()
                            ->helperText('Foto latar belakang utama di bagian atas Beranda (disarankan rasio 16:9).'),
                        TextInput::make('content.hero.background_image_alt')
                            ->label('Teks Alt Foto Latar')
                            ->placeholder('Panggung konser malam dengan tata cahaya sorot spektakuler')
                            ->maxLength(255)
                            ->helperText('Deskripsi singkat foto latar untuk SEO dan pembaca layar.'),
                    ]),
                Section::make('Kartu Statistik & Showreel')
                    ->description('Kartu angka proyek di kiri bawah Hero serta kotak pratinjau showreel & tahun pengalaman di kanan bawah.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('content.hero.stat_number')
                            ->label('Angka Statistik Utama')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->placeholder('650')
                            ->helperText('Angka animasi di kartu putih kiri bawah Hero.'),
                        TextInput::make('content.hero.stat_suffix')
                            ->label('Akhiran Angka Statistik')
                            ->placeholder('+')
                            ->maxLength(20)
                            ->helperText('Simbol setelah angka statistik utama (misalnya "+").'),
                        TextInput::make('content.hero.stat_label')
                            ->label('Keterangan Statistik Utama')
                            ->placeholder('Konser, pameran & event sukses digelar')
                            ->maxLength(255)
                            ->helperText('Teks di bawah angka pada kartu putih kiri bawah Hero.'),
                        TextInput::make('content.hero.stat_cta_label')
                            ->label('Label Tombol Kartu Statistik')
                            ->placeholder('Minta Penawaran')
                            ->maxLength(100)
                            ->helperText('Teks tombol hitam di bagian bawah kartu putih Hero (mengarah ke WhatsApp).'),
                        FileUpload::make('content.hero.showreel_image')
                            ->label('Foto Pratinjau Showreel')
                            ->image()
                            ->disk('public')
                            ->directory('uploads')
                            ->imageEditor()
                            ->helperText('Gambar thumbnail di kotak kecil showreel pada kanan bawah Hero.'),
                        TextInput::make('content.hero.showreel_image_alt')
                            ->label('Teks Alt Foto Showreel')
                            ->placeholder('Cuplikan showreel produksi panggung dan sound system')
                            ->maxLength(255)
                            ->helperText('Deskripsi singkat foto showreel untuk SEO dan aksesibilitas.'),
                        TextInput::make('content.hero.showreel_label')
                            ->label('Label Showreel')
                            ->placeholder('Showreel 2025')
                            ->maxLength(100)
                            ->helperText('Teks di pojok kiri atas kotak showreel.'),
                        TextInput::make('content.hero.showreel_aria_label')
                            ->label('Label Aksesibilitas Tombol Showreel')
                            ->placeholder('Putar showreel 2025')
                            ->maxLength(150)
                            ->helperText('Teks yang dibacakan pembaca layar untuk tombol showreel.'),
                        TextInput::make('content.hero.experience_number')
                            ->label('Angka Tahun Pengalaman')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->placeholder('12')
                            ->helperText('Angka besar di samping kotak showreel kanan bawah Hero.'),
                        TextInput::make('content.hero.experience_suffix')
                            ->label('Akhiran Angka Pengalaman')
                            ->placeholder('+')
                            ->maxLength(20)
                            ->helperText('Simbol setelah angka pengalaman (misalnya "+").'),
                        TextInput::make('content.hero.experience_label')
                            ->label('Keterangan Pengalaman')
                            ->placeholder('Tahun di belakang panggung')
                            ->maxLength(255)
                            ->columnSpanFull()
                            ->helperText('Teks di bawah angka tahun pengalaman di kanan bawah Hero.'),
                    ]),
            ]);
    }

    protected static function introTab(): Tab
    {
        return Tab::make('Tentang Kami')
            ->schema([
                Section::make('Bagian Pengantar (01)')
                    ->description('Tampil tepat di bawah Hero Beranda untuk memperkenalkan tim dan kapasitas gudang.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('content.intro.eyebrow')
                            ->label('Label Kecil (Eyebrow)')
                            ->placeholder('Tentang kami')
                            ->maxLength(100)
                            ->helperText('Teks kecil di sisi kiri bagian Tentang Kami (01).'),
                        TextInput::make('content.intro.cta_label')
                            ->label('Label Tombol Tautan')
                            ->placeholder('Kenali kami')
                            ->maxLength(100)
                            ->helperText('Teks tombol bulat yang mengarah ke halaman Tentang Kami.'),
                        Textarea::make('content.intro.heading')
                            ->label('Pernyataan Utama')
                            ->rows(3)
                            ->placeholder('**Kami bukan sekadar rental tenda dan alat.** Kami kru yang memastikan... [[tepat sebelum acara dimulai.]]')
                            ->columnSpanFull()
                            ->helperText('Teks besar bagian Tentang Kami. Gunakan **teks** untuk warna gelap, [[teks]] untuk warna oranye, dan Enter untuk baris baru.'),
                        Repeater::make('content.intro.stats')
                            ->label('Angka Sorotan')
                            ->schema([
                                TextInput::make('value')
                                    ->label('Nilai / Angka')
                                    ->required()
                                    ->placeholder('4.000 m²')
                                    ->maxLength(100)
                                    ->helperText('Angka besar yang ditampilkan (misalnya "4.000 m²" atau "80+ kru").'),
                                TextInput::make('label')
                                    ->label('Keterangan')
                                    ->required()
                                    ->placeholder('Gudang tenda & peralatan sendiri')
                                    ->maxLength(255)
                                    ->helperText('Penjelasan singkat di bawah angka sorotan.'),
                            ])
                            ->columns(2)
                            ->defaultItems(0)
                            ->reorderable()
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['value'] ?? null)
                            ->addActionLabel('Tambah Angka Sorotan')
                            ->columnSpanFull()
                            ->helperText('Deretan angka ringkas yang tampil di sebelah tombol "Kenali kami".'),
                    ]),
            ]);
    }

    protected static function projectsTab(): Tab
    {
        return Tab::make('Dokumentasi Proyek')
            ->schema([
                Section::make('Header & Kontrol Galeri Proyek (02)')
                    ->description('Mengatur teks pengantar bagian galeri proyek horizontal di Beranda. Daftar fotonya dikelola di menu Portofolio → Dokumentasi Proyek.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('content.projects.eyebrow')
                            ->label('Label Kecil (Eyebrow)')
                            ->placeholder('Dokumentasi proyek')
                            ->maxLength(100)
                            ->helperText('Teks kecil di atas judul bagian Dokumentasi Proyek (02).'),
                        TextInput::make('content.projects.scroll_hint')
                            ->label('Label Lingkaran Scroll')
                            ->placeholder('Scroll')
                            ->maxLength(50)
                            ->helperText('Kata singkat di dalam lingkaran petunjuk scroll pada galeri desktop.'),
                        Textarea::make('content.projects.heading')
                            ->label('Judul Bagian')
                            ->rows(2)
                            ->placeholder("650+ tenda & panggung,\nsatu per satu.")
                            ->columnSpanFull()
                            ->helperText('Judul besar bagian Dokumentasi Proyek. Mendukung [[oranye]], **gelap**, dan Enter.'),
                        Textarea::make('content.projects.description')
                            ->label('Deskripsi Bagian')
                            ->rows(3)
                            ->placeholder('Dokumentasi asli dari berbagai acara yang kami tangani...')
                            ->columnSpanFull()
                            ->helperText('Paragraf penjelasan di sisi kanan judul Dokumentasi Proyek.'),
                        TextInput::make('content.projects.counter_suffix')
                            ->label('Satuan Penghitung Proyek')
                            ->placeholder('proyek')
                            ->maxLength(50)
                            ->helperText('Kata di belakang angka penghitung galeri (contoh: "03 / 12 proyek").'),
                        TextInput::make('content.projects.all_link_label')
                            ->label('Label Tautan Semua Dokumentasi')
                            ->placeholder('Lihat semua dokumentasi')
                            ->maxLength(120)
                            ->helperText('Teks tautan di pojok kanan bawah bagian Dokumentasi Proyek.'),
                        TextInput::make('content.projects.all_link_url')
                            ->label('URL Tautan Semua Dokumentasi')
                            ->placeholder('https://instagram.com/pratamajaya')
                            ->maxLength(500)
                            ->columnSpanFull()
                            ->helperText('Alamat tujuan saat pengunjung mengklik tautan "Lihat semua dokumentasi" (misalnya profil Instagram).'),
                    ]),
            ]);
    }

    protected static function servicesTab(): Tab
    {
        return Tab::make('Layanan Kami')
            ->schema([
                Section::make('Bagian Pilihan Layanan (03)')
                    ->description('Mengatur teks pengantar bagian tab layanan di Beranda. Item layanannya dikelola di menu Layanan & Harga → Layanan.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('content.services.eyebrow')
                            ->label('Label Kecil (Eyebrow)')
                            ->placeholder('Layanan kami')
                            ->maxLength(100)
                            ->helperText('Teks kecil di atas judul bagian Layanan Kami (03).'),
                        TextInput::make('content.services.pricelist_cta_label')
                            ->label('Label Tautan Price List')
                            ->placeholder('Lihat price list lengkap')
                            ->maxLength(120)
                            ->helperText('Teks tautan bergaris bawah di kanan atas bagian Layanan Kami menuju halaman Layanan & Harga.'),
                        Textarea::make('content.services.heading')
                            ->label('Judul Bagian')
                            ->rows(2)
                            ->placeholder("Semua yang acara &\npanggung Anda butuhkan.")
                            ->columnSpanFull()
                            ->helperText('Judul besar bagian Layanan Kami. Mendukung [[oranye]], **gelap**, dan Enter.'),
                        Textarea::make('content.services.description')
                            ->label('Deskripsi Bagian')
                            ->rows(3)
                            ->placeholder('Sewa tenda saja untuk acara Anda, atau paket lengkap...')
                            ->columnSpanFull()
                            ->helperText('Paragraf penjelasan di sisi kanan judul bagian Layanan Kami.'),
                        TextInput::make('content.services.starting_prefix')
                            ->label('Awalan Harga Mulai')
                            ->placeholder('Mulai')
                            ->maxLength(50)
                            ->helperText('Kata sebelum harga di lencana putih pojok kanan atas foto layanan (contoh: "Mulai Rp 85rb / m²").'),
                        TextInput::make('content.services.detail_link_label')
                            ->label('Label Tautan Detail Layanan')
                            ->placeholder('Lihat detail & harga')
                            ->maxLength(120)
                            ->helperText('Teks tautan di bagian bawah kartu pratinjau layanan yang membuka halaman detail produk.'),
                    ]),
            ]);
    }

    protected static function coverageTab(): Tab
    {
        return Tab::make('Jangkauan Layanan')
            ->schema([
                Section::make('Bagian Peta Jangkauan (04)')
                    ->description('Mengatur judul, statistik, dan keterangan legenda peta di Beranda. Titik pin kotanya dikelola di menu Portofolio → Area Layanan.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('content.coverage.eyebrow')
                            ->label('Label Kecil (Eyebrow)')
                            ->placeholder('Jangkauan layanan')
                            ->maxLength(100)
                            ->helperText('Teks kecil di atas judul bagian Jangkauan Layanan (04).'),
                        TextInput::make('content.coverage.hub_label_prefix')
                            ->label('Awalan Label Pusat di Peta')
                            ->placeholder('Pusat')
                            ->maxLength(50)
                            ->helperText('Kata di depan nama kota pusat pada pin peta (contoh: "Pusat Tangerang").'),
                        Textarea::make('content.coverage.heading')
                            ->label('Judul Bagian')
                            ->rows(2)
                            ->placeholder("Pusat di Tangerang\n& Purwokerto.")
                            ->columnSpanFull()
                            ->helperText('Judul besar bagian Jangkauan Layanan. Mendukung [[oranye]], **gelap**, dan Enter.'),
                        Repeater::make('content.coverage.stats')
                            ->label('Statistik Jangkauan')
                            ->schema([
                                TextInput::make('value')
                                    ->label('Nilai')
                                    ->required()
                                    ->placeholder('2 Pusat')
                                    ->maxLength(100)
                                    ->helperText('Teks besar pada kotak statistik (disarankan 3 item agar rapi).'),
                                TextInput::make('label')
                                    ->label('Keterangan')
                                    ->required()
                                    ->placeholder('Tangerang & Purwokerto')
                                    ->maxLength(255)
                                    ->helperText('Keterangan singkat di bawah nilai statistik.'),
                            ])
                            ->columns(2)
                            ->defaultItems(0)
                            ->reorderable()
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['value'] ?? null)
                            ->addActionLabel('Tambah Statistik')
                            ->columnSpanFull()
                            ->helperText('Tiga angka statistik di sisi kanan judul peta Jangkauan Layanan.'),
                        TextInput::make('content.coverage.legend_primary')
                            ->label('Legenda Utama (Oranye)')
                            ->placeholder('Pusat Tangerang & Purwokerto · gratis transport')
                            ->maxLength(255)
                            ->columnSpanFull()
                            ->helperText('Keterangan titik berwarna oranye di legenda bawah peta.'),
                        TextInput::make('content.coverage.legend_secondary')
                            ->label('Legenda Sekunder (Persik)')
                            ->placeholder('Banyumas, Purbalingga, Cilacap, Kebumen & Tangerang Raya')
                            ->maxLength(255)
                            ->columnSpanFull()
                            ->helperText('Keterangan titik berwarna persik di legenda bawah peta.'),
                        TextInput::make('content.coverage.legend_other')
                            ->label('Legenda Wilayah Lain (Abu-abu)')
                            ->placeholder('Wilayah Jawa lainnya · by request')
                            ->maxLength(255)
                            ->helperText('Keterangan titik berwarna abu-abu di legenda bawah peta.'),
                        TextInput::make('content.coverage.mobile_list_prefix')
                            ->label('Awalan Daftar Kota Mobile')
                            ->placeholder('Titik layanan:')
                            ->maxLength(100)
                            ->helperText('Kata pembuka sebelum daftar nama kota pada tampilan layar ponsel.'),
                    ]),
            ]);
    }
}
