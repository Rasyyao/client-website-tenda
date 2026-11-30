<?php

namespace App\Filament\Resources\Pages\Schemas\Content;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs\Tab;

class AboutContent
{
    /**
     * Build the section tabs for the about page in the exact order shown on the website.
     *
     * @return array<int, Tab>
     */
    public static function tabs(): array
    {
        return [
            self::heroTab(),
            self::profileTab(),
            self::visionMissionTab(),
            self::termsTab(),
        ];
    }

    protected static function heroTab(): Tab
    {
        return Tab::make('Hero')
            ->schema([
                Section::make('Banner Atas Halaman Tentang Kami')
                    ->description('Tampil paling atas saat pengunjung membuka halaman /tentang-kami.')
                    ->columns(2)
                    ->schema([
                        FileUpload::make('content.hero.image')
                            ->label('Foto Latar Hero')
                            ->image()
                            ->disk('public')
                            ->directory('uploads')
                            ->imageEditor()
                            ->helperText('Foto latar penuh di bagian atas halaman Tentang Kami.'),
                        TextInput::make('content.hero.image_alt')
                            ->label('Teks Alt Foto Latar')
                            ->placeholder('Penonton membentuk hati dengan tangan di depan panggung acara')
                            ->maxLength(255)
                            ->helperText('Deskripsi foto latar untuk SEO dan pembaca layar.'),
                        TextInput::make('content.hero.badge')
                            ->label('Lencana Atas')
                            ->placeholder('Tentang Pratama Jaya · berdiri sejak 2012')
                            ->maxLength(255)
                            ->columnSpanFull()
                            ->helperText('Teks kecil di dalam kapsul di atas judul utama halaman Tentang Kami.'),
                        Textarea::make('content.hero.title')
                            ->label('Judul Utama (H1)')
                            ->rows(2)
                            ->placeholder('Tentang Kami[[.]]')
                            ->columnSpanFull()
                            ->helperText('Judul besar di tengah Hero halaman Tentang Kami. Mendukung [[oranye]], **gelap**, dan Enter.'),
                        Textarea::make('content.hero.subtitle')
                            ->label('Subjudul Pengantar')
                            ->rows(3)
                            ->placeholder('Sejak 2012 kami menyediakan tenda dan produksi panggung untuk 650+ acara...')
                            ->columnSpanFull()
                            ->helperText('Paragraf pengantar di bawah judul utama halaman Tentang Kami.'),
                        TextInput::make('content.hero.primary_cta_label')
                            ->label('Label Tombol Utama')
                            ->placeholder('Kenali Kami')
                            ->maxLength(100)
                            ->helperText('Teks tombol oranye yang menggulir langsung ke bagian Company Profile.'),
                        TextInput::make('content.hero.secondary_cta_label')
                            ->label('Label Tombol Sekunder')
                            ->placeholder('Profil Perusahaan (PDF)')
                            ->maxLength(120)
                            ->helperText('Teks tombol transparan untuk mengunduh company profile PDF.'),
                        TextInput::make('content.hero.secondary_cta_url')
                            ->label('URL Tombol Sekunder')
                            ->placeholder('#')
                            ->maxLength(500)
                            ->columnSpanFull()
                            ->helperText('Tautan berkas PDF company profile (isi "#" jika belum tersedia).'),
                        TextInput::make('content.hero.left_note')
                            ->label('Catatan Kiri Bawah')
                            ->placeholder('Berdiri sejak 2012')
                            ->maxLength(150)
                            ->helperText('Teks singkat di pojok kiri bawah banner Hero.'),
                        TextInput::make('content.hero.right_note')
                            ->label('Catatan Kanan Bawah')
                            ->placeholder('650+ konser & acara di Jawa')
                            ->maxLength(150)
                            ->helperText('Teks singkat di pojok kanan bawah banner Hero.'),
                        TextInput::make('content.hero.scroll_label')
                            ->label('Label Petunjuk Scroll')
                            ->placeholder('Scroll untuk kenal kami')
                            ->maxLength(100)
                            ->columnSpanFull()
                            ->helperText('Teks kecil di bawah ikon scroll pada bagian tengah bawah Hero.'),
                    ]),
            ]);
    }

    protected static function profileTab(): Tab
    {
        return Tab::make('Company Profile')
            ->schema([
                Section::make('Cerita & Foto Perusahaan (01)')
                    ->description('Menjelaskan sejarah singkat, foto utama, statistik perusahaan, dan lini masa perjalanan.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('content.profile.eyebrow')
                            ->label('Label Kecil (Eyebrow)')
                            ->placeholder('Company profile')
                            ->maxLength(100)
                            ->columnSpanFull()
                            ->helperText('Teks kecil di atas judul bagian Company Profile (01).'),
                        Textarea::make('content.profile.heading')
                            ->label('Judul Bagian')
                            ->rows(2)
                            ->placeholder('Dari 5 tenda sarnafil, jadi mitra tenda & produksi event skala besar.')
                            ->columnSpanFull()
                            ->helperText('Judul besar bagian Company Profile. Mendukung [[oranye]], **gelap**, dan Enter.'),
                        Textarea::make('content.profile.lead_paragraph')
                            ->label('Paragraf Pembuka')
                            ->rows(3)
                            ->placeholder('Pratama Jaya Tenda berdiri tahun 2012...')
                            ->columnSpanFull()
                            ->helperText('Paragraf pertama (ukuran teks lebih besar) di sisi kanan judul Company Profile.'),
                        Textarea::make('content.profile.body_paragraph')
                            ->label('Paragraf Lanjutan')
                            ->rows(4)
                            ->placeholder('Hari ini kami menjadi vendor utama untuk produksi konser & festival musik...')
                            ->columnSpanFull()
                            ->helperText('Paragraf kedua di bawah paragraf pembuka pada bagian Company Profile.'),
                        FileUpload::make('content.profile.image')
                            ->label('Foto Profil Perusahaan')
                            ->image()
                            ->disk('public')
                            ->directory('uploads')
                            ->imageEditor()
                            ->helperText('Foto besar di sisi kiri grid kartu statistik pada bagian Company Profile.'),
                        TextInput::make('content.profile.image_alt')
                            ->label('Teks Alt Foto Profil')
                            ->placeholder('Panggung festival dengan rigging truss dan ribuan penonton')
                            ->maxLength(255)
                            ->helperText('Deskripsi isi foto profil untuk SEO dan aksesibilitas.'),
                        TextInput::make('content.profile.image_caption')
                            ->label('Keterangan Kapsul Foto')
                            ->placeholder('Workshop & gudang · Tangerang & Purwokerto')
                            ->maxLength(200)
                            ->columnSpanFull()
                            ->helperText('Teks di kapsul putih pojok kiri bawah foto profil.'),
                    ]),
                Section::make('Kartu Statistik & Lini Masa')
                    ->description('Empat kartu angka di kanan foto profil serta tonggak sejarah perusahaan di bawahnya.')
                    ->schema([
                        Repeater::make('content.profile.stats')
                            ->label('Kartu Statistik')
                            ->schema([
                                TextInput::make('label')
                                    ->label('Keterangan')
                                    ->required()
                                    ->placeholder('Konser & event sukses')
                                    ->maxLength(120)
                                    ->helperText('Judul kecil di bagian atas kartu statistik.'),
                                TextInput::make('value')
                                    ->label('Nilai Tampilan')
                                    ->required()
                                    ->placeholder('650+')
                                    ->maxLength(50)
                                    ->helperText('Teks angka besar di bagian bawah kartu (contoh: "2012", "650+", "4.000 m²").'),
                                TextInput::make('count')
                                    ->label('Angka Animasi (Opsional)')
                                    ->numeric()
                                    ->integer()
                                    ->minValue(0)
                                    ->nullable()
                                    ->placeholder('650')
                                    ->helperText('Isi angka bulat jika ingin efek hitung naik berakhiran "+". Kosongkan untuk teks biasa seperti tahun atau luas.'),
                            ])
                            ->columns(3)
                            ->defaultItems(0)
                            ->reorderable()
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => trim(($state['value'] ?? '').' — '.($state['label'] ?? ''), ' —') ?: null)
                            ->addActionLabel('Tambah Kartu Statistik')
                            ->helperText('Disarankan 4 kartu agar membentuk kotak 2×2 yang simetris di kanan foto.'),
                        Repeater::make('content.profile.milestones')
                            ->label('Lini Masa Perjalanan')
                            ->schema([
                                TextInput::make('year')
                                    ->label('Tahun')
                                    ->required()
                                    ->placeholder('2012')
                                    ->maxLength(20)
                                    ->helperText('Tahun tonggak sejarah.'),
                                Textarea::make('text')
                                    ->label('Pencapaian')
                                    ->required()
                                    ->rows(2)
                                    ->placeholder('Mulai dari 5 tenda sarnafil untuk hajatan, bazar, & acara warga.')
                                    ->helperText('Ringkasan singkat pencapaian pada tahun tersebut.'),
                            ])
                            ->columns(2)
                            ->defaultItems(0)
                            ->reorderable()
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['year'] ?? null)
                            ->addActionLabel('Tambah Tonggak Tahun')
                            ->helperText('Garis waktu sejarah yang tampil mendatar 5 kolom di bawah foto profil.'),
                    ]),
            ]);
    }

    protected static function visionMissionTab(): Tab
    {
        return Tab::make('Visi & Misi')
            ->schema([
                Section::make('Bagian Visi & Misi (02)')
                    ->description('Tampil pada bagian berlatar krem di tengah halaman Tentang Kami.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('content.vision_mission.eyebrow')
                            ->label('Label Kecil (Eyebrow)')
                            ->placeholder('Visi & Misi')
                            ->maxLength(100)
                            ->helperText('Teks kecil di sisi kiri bagian Visi & Misi (02).'),
                        TextInput::make('content.vision_mission.vision_label')
                            ->label('Label Visi')
                            ->placeholder('Visi kami')
                            ->maxLength(100)
                            ->helperText('Label huruf kapital kecil tepat di atas kalimat Visi.'),
                        Textarea::make('content.vision_mission.vision_heading')
                            ->label('Kalimat Visi')
                            ->rows(3)
                            ->placeholder('Menjadi mitra sewa tenda dan produksi panggung... [[tepat waktu, aman, dan transparan]]...')
                            ->columnSpanFull()
                            ->helperText('Kalimat visi berukuran besar. Gunakan [[teks]] untuk sorotan oranye, **teks** untuk gelap, dan Enter untuk baris baru.'),
                        TextInput::make('content.vision_mission.mission_heading')
                            ->label('Judul Bagian Misi')
                            ->placeholder('Misi kami')
                            ->maxLength(120)
                            ->helperText('Judul di sebelah kiri atas daftar kartu misi.'),
                        TextInput::make('content.vision_mission.mission_subtitle')
                            ->label('Subjudul Bagian Misi')
                            ->placeholder('Empat janji yang kami pegang di setiap proyek')
                            ->maxLength(200)
                            ->helperText('Keterangan singkat di sebelah kanan judul Misi.'),
                        Repeater::make('content.vision_mission.missions')
                            ->label('Daftar Kartu Misi')
                            ->schema([
                                TextInput::make('title')
                                    ->label('Judul Misi')
                                    ->required()
                                    ->placeholder('Tepat waktu')
                                    ->maxLength(120)
                                    ->helperText('Judul singkat misi pada kartu bernomor otomatis (01, 02, dst.).'),
                                Textarea::make('text')
                                    ->label('Penjelasan Misi')
                                    ->required()
                                    ->rows(2)
                                    ->placeholder('Tenda dan perlengkapan berdiri siap pakai sebelum jadwal acara...')
                                    ->helperText('Uraian singkat janji atau standar kerja perusahaan.'),
                            ])
                            ->columns(2)
                            ->defaultItems(0)
                            ->reorderable()
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? null)
                            ->addActionLabel('Tambah Misi')
                            ->columnSpanFull()
                            ->helperText('Daftar kartu misi (disarankan 4 kartu; kartu terakhir otomatis berlatar hitam).'),
                    ]),
            ]);
    }

    protected static function termsTab(): Tab
    {
        return Tab::make('Syarat & Ketentuan')
            ->schema([
                Section::make('Bagian Syarat & Ketentuan (03)')
                    ->description('Tampil sebagai daftar akordeon di bagian bawah halaman Tentang Kami sebelum kotak CTA.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('content.terms.eyebrow')
                            ->label('Label Kecil (Eyebrow)')
                            ->placeholder('Syarat & ketentuan')
                            ->maxLength(100)
                            ->helperText('Teks kecil di atas judul bagian Syarat & Ketentuan (03).'),
                        TextInput::make('content.terms.updated_label')
                            ->label('Catatan Tanggal Pembaruan')
                            ->placeholder('Terakhir diperbarui: Januari 2026')
                            ->maxLength(120)
                            ->helperText('Teks kecil di bawah tombol unduh S&K.'),
                        Textarea::make('content.terms.heading')
                            ->label('Judul Bagian')
                            ->rows(2)
                            ->placeholder('Aturan main yang jelas sejak awal.')
                            ->columnSpanFull()
                            ->helperText('Judul besar di kolom kiri bagian Syarat & Ketentuan. Mendukung [[oranye]], **gelap**, dan Enter.'),
                        Textarea::make('content.terms.description')
                            ->label('Deskripsi Singkat')
                            ->rows(3)
                            ->placeholder('Kami ingin setiap klien tahu persis apa yang disepakati...')
                            ->columnSpanFull()
                            ->helperText('Penjelasan singkat di bawah judul kolom kiri Syarat & Ketentuan.'),
                        TextInput::make('content.terms.download_label')
                            ->label('Label Tombol Unduh S&K')
                            ->placeholder('Unduh S&K lengkap (PDF)')
                            ->maxLength(120)
                            ->helperText('Teks tombol unduh berkas S&K di kolom kiri.'),
                        TextInput::make('content.terms.download_url')
                            ->label('URL Berkas S&K (PDF)')
                            ->placeholder('#')
                            ->maxLength(500)
                            ->helperText('Tautan berkas PDF syarat & ketentuan (isi "#" jika belum tersedia).'),
                        Repeater::make('content.terms.items')
                            ->label('Daftar Pasal Syarat & Ketentuan')
                            ->schema([
                                TextInput::make('title')
                                    ->label('Judul Pasal')
                                    ->required()
                                    ->placeholder('Pemesanan & uang muka')
                                    ->maxLength(150)
                                    ->helperText('Judul yang tampil pada kepala akordeon bernomor otomatis.'),
                                Textarea::make('text')
                                    ->label('Penjelasan Pasal')
                                    ->required()
                                    ->rows(2)
                                    ->placeholder('Pemesanan dianggap sah setelah DP 50% dari total penawaran kami terima.')
                                    ->helperText('Paragraf penjelasan ketika akordeon dibuka.'),
                                Repeater::make('points')
                                    ->label('Poin-poin Rincian')
                                    ->simple(
                                        TextInput::make('point')
                                            ->required()
                                            ->placeholder('DP dibayar maksimal 3 hari setelah penawaran disetujui')
                                            ->maxLength(255),
                                    )
                                    ->defaultItems(0)
                                    ->reorderable()
                                    ->addActionLabel('Tambah Poin')
                                    ->helperText('Daftar poin bertitik oranye di bawah penjelasan pasal.'),
                            ])
                            ->defaultItems(0)
                            ->reorderable()
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? null)
                            ->addActionLabel('Tambah Pasal S&K')
                            ->columnSpanFull()
                            ->helperText('Pasal-pasal syarat & ketentuan yang dapat dibuka-tutup oleh pengunjung.'),
                    ]),
            ]);
    }
}
