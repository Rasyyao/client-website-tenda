<?php

namespace App\Filament\Resources\Pages\Schemas\Content;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs\Tab;

class GlobalContent
{
    /**
     * Build the section tabs for global navigation, CTA, and footer elements.
     *
     * @return array<int, Tab>
     */
    public static function tabs(): array
    {
        return [
            self::navTab(),
            self::ctaTab(),
            self::footerTab(),
        ];
    }

    protected static function navTab(): Tab
    {
        return Tab::make('Navigasi Atas')
            ->schema([
                Section::make('Menu Navigasi Utama')
                    ->description('Label menu yang tampil di bilah navigasi atas dan menu ponsel pada seluruh halaman website.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('content.nav.home_label')
                            ->label('Label Menu Beranda')
                            ->placeholder('Beranda')
                            ->maxLength(60)
                            ->helperText('Teks tautan Beranda di menu atas dan daftar halaman footer.'),
                        TextInput::make('content.nav.services_label')
                            ->label('Label Menu Layanan')
                            ->placeholder('Layanan & Harga')
                            ->maxLength(60)
                            ->helperText('Teks tautan Layanan di menu atas dan daftar halaman footer.'),
                        TextInput::make('content.nav.about_label')
                            ->label('Label Menu Tentang Kami')
                            ->placeholder('Tentang Kami')
                            ->maxLength(60)
                            ->helperText('Teks tautan Tentang Kami di menu atas dan daftar halaman footer.'),
                        TextInput::make('content.nav.contact_label')
                            ->label('Label Tombol Kontak (Desktop)')
                            ->placeholder('Kontak')
                            ->maxLength(60)
                            ->helperText('Teks tombol oranye di ujung kanan menu atas desktop (mengarah ke WhatsApp).'),
                        TextInput::make('content.nav.mobile_contact_label')
                            ->label('Label Tombol Kontak (Mobile)')
                            ->placeholder('Kontak via WhatsApp')
                            ->maxLength(80)
                            ->helperText('Teks tombol oranye di dalam menu dropdown tampilan ponsel.'),
                        TextInput::make('content.nav.skip_to_content')
                            ->label('Label Aksesibilitas "Lewati ke Konten"')
                            ->placeholder('Lewati ke konten')
                            ->maxLength(80)
                            ->helperText('Tautan khusus pengguna keyboard/pembaca layar untuk langsung melompat ke isi halaman.'),
                    ]),
            ]);
    }

    protected static function ctaTab(): Tab
    {
        return Tab::make('Ajakan (CTA Global)')
            ->schema([
                Section::make('Kotak Ajakan Oranye di Bawah Halaman')
                    ->description('Bagian ajakan konsultasi oranye yang muncul di bagian bawah Beranda, Layanan & Harga, serta Tentang Kami.')
                    ->columns(2)
                    ->schema([
                        Textarea::make('content.cta.heading')
                            ->label('Judul Ajakan')
                            ->rows(2)
                            ->placeholder('Siap wujudkan panggung & acara terbaik Anda?')
                            ->columnSpanFull()
                            ->helperText('Judul besar di sisi kiri kotak CTA oranye. Mendukung [[oranye]], **gelap**, dan Enter.'),
                        Textarea::make('content.cta.description')
                            ->label('Deskripsi Ajakan')
                            ->rows(3)
                            ->placeholder('Mulai dari konser musik, festival, pameran, hingga acara korporat...')
                            ->columnSpanFull()
                            ->helperText('Paragraf penjelasan di bawah judul kotak CTA oranye.'),
                        TextInput::make('content.cta.whatsapp_label')
                            ->label('Label Tombol WhatsApp')
                            ->placeholder('Chat via WhatsApp')
                            ->maxLength(100)
                            ->helperText('Teks tombol hitam di dalam kotak CTA oranye.'),
                        TextInput::make('content.cta.phone_prefix')
                            ->label('Teks Sebelum Nomor Telepon')
                            ->placeholder('atau telepon')
                            ->maxLength(60)
                            ->helperText('Teks kecil di atas nomor telepon sebelah tombol WhatsApp.'),
                        TextInput::make('content.cta.badge_number')
                            ->label('Angka Lencana Respon')
                            ->placeholder('1×24')
                            ->maxLength(30)
                            ->helperText('Angka oranye besar di dalam lingkaran hitam (contoh: "1×24").'),
                        TextInput::make('content.cta.badge_label')
                            ->label('Label Lencana Respon')
                            ->placeholder('Jam respon')
                            ->maxLength(60)
                            ->helperText('Teks kecil di bawah angka pada lingkaran hitam (contoh: "Jam respon").'),
                        FileUpload::make('content.cta.primary_image')
                            ->label('Foto Pertama (Kiri Atas)')
                            ->image()
                            ->disk('public')
                            ->directory('uploads')
                            ->imageEditor()
                            ->helperText('Foto berbingkai putih posisi miring kiri di sisi kanan kotak CTA.'),
                        TextInput::make('content.cta.primary_image_alt')
                            ->label('Teks Alt Foto Pertama')
                            ->placeholder('Penonton membentuk hati dengan tangan di depan panggung')
                            ->maxLength(255)
                            ->helperText('Deskripsi singkat foto pertama untuk SEO dan aksesibilitas.'),
                        FileUpload::make('content.cta.secondary_image')
                            ->label('Foto Kedua (Kanan Bawah)')
                            ->image()
                            ->disk('public')
                            ->directory('uploads')
                            ->imageEditor()
                            ->helperText('Foto berbingkai putih posisi miring kanan di sisi kanan kotak CTA.'),
                        TextInput::make('content.cta.secondary_image_alt')
                            ->label('Teks Alt Foto Kedua')
                            ->placeholder('Penonton konser dengan lampu panggung oranye')
                            ->maxLength(255)
                            ->helperText('Deskripsi singkat foto kedua untuk SEO dan aksesibilitas.'),
                    ]),
            ]);
    }

    protected static function footerTab(): Tab
    {
        return Tab::make('Footer')
            ->schema([
                Section::make('Label Kolom & Hak Cipta Footer')
                    ->description('Mengatur judul kolom dan teks bawah pada footer hitam di semua halaman. Info kontak & sosial media diatur di Pengaturan Situs.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('content.footer.pages_heading')
                            ->label('Judul Kolom Halaman')
                            ->placeholder('Halaman')
                            ->maxLength(60)
                            ->helperText('Judul berwarna oranye di atas daftar tautan halaman pada footer.'),
                        TextInput::make('content.footer.services_heading')
                            ->label('Judul Kolom Layanan')
                            ->placeholder('Layanan')
                            ->maxLength(60)
                            ->helperText('Judul berwarna oranye di atas daftar tautan layanan pada footer.'),
                        TextInput::make('content.footer.contact_heading')
                            ->label('Judul Kolom Kontak')
                            ->placeholder('Kontak')
                            ->maxLength(60)
                            ->helperText('Judul berwarna oranye di atas telepon, email, dan alamat pada footer.'),
                        TextInput::make('content.footer.back_to_top_label')
                            ->label('Label Kembali ke Atas')
                            ->placeholder('Kembali ke atas')
                            ->maxLength(80)
                            ->helperText('Teks tautan di pojok kanan bawah footer untuk kembali ke atas halaman.'),
                        TextInput::make('content.footer.copyright_suffix')
                            ->label('Teks Akhiran Hak Cipta')
                            ->placeholder('Semua hak dilindungi.')
                            ->maxLength(150)
                            ->columnSpanFull()
                            ->helperText('Kalimat setelah tahun dan nama resmi perusahaan di pojok kiri bawah footer.'),
                    ]),
            ]);
    }
}
