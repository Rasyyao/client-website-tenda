<?php

namespace App\Filament\Resources\Pages\Schemas;

use App\Models\Faq;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Testimonial;
use Filament\Forms\Components\Builder;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class PageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Halaman')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Konten')
                            ->columns(2)
                            ->schema([
                                TextInput::make('title')
                                    ->label('Judul Halaman')
                                    ->required()
                                    ->maxLength(255)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (string $operation, ?string $state, Set $set): void {
                                        if ($operation !== 'create') {
                                            return;
                                        }

                                        $set('slug', Str::slug($state ?? ''));
                                    })
                                    ->helperText('Judul utama halaman yang tampil sebagai H1.'),
                                TextInput::make('slug')
                                    ->label('Slug URL')
                                    ->required()
                                    ->maxLength(255)
                                    ->unique(ignoreRecord: true)
                                    ->helperText('Mengubah slug akan mengubah alamat URL halaman dan dapat memutus tautan lama.'),
                                Builder::make('blocks')
                                    ->label('Blok Konten Halaman')
                                    ->columnSpanFull()
                                    ->collapsible()
                                    ->cloneable()
                                    ->addActionLabel('Tambah Blok Konten')
                                    ->blocks([
                                        Block::make('hero')
                                            ->label('Hero')
                                            ->schema([
                                                TextInput::make('heading')
                                                    ->label('Judul Utama')
                                                    ->required()
                                                    ->maxLength(255),
                                                Textarea::make('subheading')
                                                    ->label('Subjudul')
                                                    ->rows(2),
                                                Grid::make(2)
                                                    ->schema([
                                                        FileUpload::make('background_image')
                                                            ->label('Gambar Latar')
                                                            ->image()
                                                            ->disk('public')
                                                            ->directory('pages'),
                                                        TextInput::make('background_image_alt')
                                                            ->label('Teks Alt Gambar Latar')
                                                            ->required()
                                                            ->maxLength(255)
                                                            ->helperText('Wajib diisi untuk SEO dan aksesibilitas.'),
                                                    ]),
                                                Grid::make(2)
                                                    ->schema([
                                                        TextInput::make('primary_cta_label')
                                                            ->label('Teks Tombol Utama')
                                                            ->maxLength(100),
                                                        TextInput::make('primary_cta_url')
                                                            ->label('Tautan Tombol Utama / WhatsApp')
                                                            ->maxLength(255),
                                                        TextInput::make('secondary_cta_label')
                                                            ->label('Teks Tombol Sekunder')
                                                            ->maxLength(100),
                                                        TextInput::make('secondary_cta_url')
                                                            ->label('Tautan Tombol Sekunder')
                                                            ->maxLength(255),
                                                    ]),
                                                Toggle::make('is_visible')
                                                    ->label('Tampilkan blok ini')
                                                    ->default(true),
                                            ]),
                                        Block::make('rich_text')
                                            ->label('Teks Kaya')
                                            ->schema([
                                                TextInput::make('heading')
                                                    ->label('Judul Bagian')
                                                    ->maxLength(255),
                                                RichEditor::make('body')
                                                    ->label('Isi Konten')
                                                    ->required(),
                                                Toggle::make('is_visible')
                                                    ->label('Tampilkan blok ini')
                                                    ->default(true),
                                            ]),
                                        Block::make('image_text')
                                            ->label('Gambar & Teks')
                                            ->schema([
                                                Grid::make(2)
                                                    ->schema([
                                                        FileUpload::make('image')
                                                            ->label('Gambar')
                                                            ->image()
                                                            ->disk('public')
                                                            ->directory('pages')
                                                            ->required(),
                                                        TextInput::make('image_alt')
                                                            ->label('Teks Alt Gambar')
                                                            ->required()
                                                            ->maxLength(255)
                                                            ->helperText('Jelaskan isi gambar untuk mesin pencari.'),
                                                    ]),
                                                TextInput::make('heading')
                                                    ->label('Judul')
                                                    ->required()
                                                    ->maxLength(255),
                                                RichEditor::make('body')
                                                    ->label('Isi Teks')
                                                    ->required(),
                                                Select::make('image_position')
                                                    ->label('Posisi Gambar')
                                                    ->options([
                                                        'left' => 'Kiri',
                                                        'right' => 'Kanan',
                                                    ])
                                                    ->default('left')
                                                    ->required(),
                                                Toggle::make('is_visible')
                                                    ->label('Tampilkan blok ini')
                                                    ->default(true),
                                            ]),
                                        Block::make('featured_services')
                                            ->label('Layanan Unggulan')
                                            ->schema([
                                                TextInput::make('heading')
                                                    ->label('Judul Bagian')
                                                    ->maxLength(255),
                                                Toggle::make('auto_featured')
                                                    ->label('Otomatis tampilkan layanan unggulan')
                                                    ->default(true),
                                                Select::make('service_ids')
                                                    ->label('Pilih Layanan Manual')
                                                    ->multiple()
                                                    ->searchable()
                                                    ->options(fn (): array => Service::query()->active()->pluck('name', 'id')->all())
                                                    ->helperText('Digunakan jika mode otomatis dinonaktifkan.'),
                                                Toggle::make('is_visible')
                                                    ->label('Tampilkan blok ini')
                                                    ->default(true),
                                            ]),
                                        Block::make('usp_grid')
                                            ->label('Keunggulan (USP)')
                                            ->schema([
                                                Repeater::make('items')
                                                    ->label('Daftar Keunggulan')
                                                    ->defaultItems(0)
                                                    ->columns(3)
                                                    ->schema([
                                                        TextInput::make('icon')
                                                            ->label('Ikon')
                                                            ->maxLength(100),
                                                        TextInput::make('title')
                                                            ->label('Judul')
                                                            ->required()
                                                            ->maxLength(255),
                                                        Textarea::make('text')
                                                            ->label('Keterangan')
                                                            ->required()
                                                            ->rows(2),
                                                    ]),
                                                Toggle::make('is_visible')
                                                    ->label('Tampilkan blok ini')
                                                    ->default(true),
                                            ]),
                                        Block::make('stats')
                                            ->label('Statistik')
                                            ->schema([
                                                Repeater::make('items')
                                                    ->label('Angka Statistik')
                                                    ->defaultItems(0)
                                                    ->columns(2)
                                                    ->schema([
                                                        TextInput::make('number')
                                                            ->label('Angka')
                                                            ->required()
                                                            ->maxLength(50)
                                                            ->placeholder('500+'),
                                                        TextInput::make('label')
                                                            ->label('Keterangan')
                                                            ->required()
                                                            ->maxLength(100)
                                                            ->placeholder('Acara sukses'),
                                                    ]),
                                                Toggle::make('is_visible')
                                                    ->label('Tampilkan blok ini')
                                                    ->default(true),
                                            ]),
                                        Block::make('testimonials')
                                            ->label('Testimoni')
                                            ->schema([
                                                TextInput::make('heading')
                                                    ->label('Judul Bagian')
                                                    ->maxLength(255),
                                                Toggle::make('show_all_active')
                                                    ->label('Tampilkan semua testimoni aktif')
                                                    ->default(true),
                                                Select::make('testimonial_ids')
                                                    ->label('Pilih Testimoni Manual')
                                                    ->multiple()
                                                    ->searchable()
                                                    ->options(fn (): array => Testimonial::query()->active()->pluck('name', 'id')->all()),
                                                Toggle::make('is_visible')
                                                    ->label('Tampilkan blok ini')
                                                    ->default(true),
                                            ]),
                                        Block::make('faq')
                                            ->label('FAQ')
                                            ->schema([
                                                TextInput::make('heading')
                                                    ->label('Judul Bagian')
                                                    ->maxLength(255),
                                                Select::make('faq_ids')
                                                    ->label('Pilih Pertanyaan (FAQ)')
                                                    ->multiple()
                                                    ->searchable()
                                                    ->options(fn (): array => Faq::query()->active()->pluck('question', 'id')->all()),
                                                Toggle::make('is_visible')
                                                    ->label('Tampilkan blok ini')
                                                    ->default(true),
                                            ]),
                                        Block::make('cta_banner')
                                            ->label('Banner CTA')
                                            ->schema([
                                                TextInput::make('heading')
                                                    ->label('Judul Ajakan')
                                                    ->required()
                                                    ->maxLength(255),
                                                Textarea::make('text')
                                                    ->label('Teks Pendukung')
                                                    ->rows(2),
                                                Grid::make(2)
                                                    ->schema([
                                                        TextInput::make('button_label')
                                                            ->label('Teks Tombol')
                                                            ->required()
                                                            ->maxLength(100),
                                                        TextInput::make('button_url')
                                                            ->label('Tautan Tombol')
                                                            ->required()
                                                            ->maxLength(255),
                                                    ]),
                                                Grid::make(2)
                                                    ->schema([
                                                        FileUpload::make('background_image')
                                                            ->label('Gambar Latar')
                                                            ->image()
                                                            ->disk('public')
                                                            ->directory('pages'),
                                                        TextInput::make('background_image_alt')
                                                            ->label('Teks Alt Gambar Latar')
                                                            ->required()
                                                            ->maxLength(255)
                                                            ->helperText('Wajib diisi untuk SEO dan aksesibilitas.'),
                                                    ]),
                                                Toggle::make('is_visible')
                                                    ->label('Tampilkan blok ini')
                                                    ->default(true),
                                            ]),
                                        Block::make('contact')
                                            ->label('Kontak')
                                            ->schema([
                                                TextInput::make('heading')
                                                    ->label('Judul Bagian')
                                                    ->maxLength(255),
                                                Toggle::make('show_map')
                                                    ->label('Tampilkan Peta Lokasi')
                                                    ->default(true),
                                                Toggle::make('show_form')
                                                    ->label('Tampilkan Formulir Kontak')
                                                    ->default(true),
                                                Toggle::make('is_visible')
                                                    ->label('Tampilkan blok ini')
                                                    ->default(true),
                                            ]),
                                        Block::make('price_table')
                                            ->label('Tabel Harga')
                                            ->schema([
                                                Select::make('service_category_id')
                                                    ->label('Kategori Layanan')
                                                    ->searchable()
                                                    ->options(fn (): array => ServiceCategory::query()->active()->pluck('name', 'id')->all())
                                                    ->required()
                                                    ->helperText('Menampilkan daftar harga aktif dari kategori terpilih.'),
                                                Toggle::make('is_visible')
                                                    ->label('Tampilkan blok ini')
                                                    ->default(true),
                                            ]),
                                    ]),
                            ]),
                        Tab::make('Pengaturan')
                            ->columns(2)
                            ->schema([
                                Select::make('status')
                                    ->label('Status Publikasi')
                                    ->options([
                                        'draft' => 'Draf',
                                        'published' => 'Terbit',
                                    ])
                                    ->default('draft')
                                    ->required()
                                    ->helperText('Halaman berstatus Draf tidak dapat diakses pengunjung.'),
                                DateTimePicker::make('published_at')
                                    ->label('Waktu Terbit')
                                    ->helperText('Kosongkan atau isi tanggal di masa lalu agar langsung tayang saat status Terbit.'),
                            ]),
                    ]),
            ]);
    }
}
