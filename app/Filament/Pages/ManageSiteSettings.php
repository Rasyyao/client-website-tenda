<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

/**
 * @property-read Schema $form
 */
class ManageSiteSettings extends Page
{
    /**
     * @var array<int, string>
     */
    private const GROUPS = ['site', 'contact', 'social'];

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static string|UnitEnum|null $navigationGroup = 'Pengaturan';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Pengaturan Situs';

    protected static ?string $title = 'Pengaturan Situs';

    protected string $view = 'filament.pages.manage-site-settings';

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $settings = Setting::query()
            ->whereIn('key', self::GROUPS)
            ->get(['key', 'value'])
            ->mapWithKeys(static fn (Setting $setting): array => [
                $setting->key => is_array($setting->value) ? $setting->value : [],
            ])
            ->all();

        $this->form->fill([
            'site' => $settings['site'] ?? [],
            'contact' => $settings['contact'] ?? [],
            'social' => $settings['social'] ?? ['links' => []],
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Tabs::make('Pengaturan Situs')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Identitas')
                            ->icon(Heroicon::OutlinedBuildingOffice2)
                            ->schema([
                                Section::make('Identitas Perusahaan & SEO Bawaan')
                                    ->description('Digunakan pada logo, judul tab browser, deskripsi footer, dan ringkasan pencarian Google bawaan.')
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('site.name')
                                            ->label('Nama Singkat Brand')
                                            ->required()
                                            ->maxLength(120)
                                            ->placeholder('Pratama Jaya')
                                            ->helperText('Tampil di logo navigasi/footer dan nama brand pada pesan WhatsApp otomatis.'),
                                        TextInput::make('site.legal_name')
                                            ->label('Nama Resmi Perusahaan')
                                            ->required()
                                            ->maxLength(160)
                                            ->placeholder('Pratama Jaya Tenda')
                                            ->helperText('Tampil pada judul tab browser dan teks hak cipta di bagian bawah footer.'),
                                        TextInput::make('site.default_title_suffix')
                                            ->label('Akhiran Judul Tab Browser')
                                            ->maxLength(120)
                                            ->placeholder('Sewa Tenda, Konser & Perlengkapan Event')
                                            ->columnSpanFull()
                                            ->helperText('Dipakai di tab browser Beranda apabila Judul SEO halaman dikosongkan.'),
                                        Textarea::make('site.tagline')
                                            ->label('Tagline / Deskripsi Footer')
                                            ->rows(3)
                                            ->placeholder('Sewa tenda dan perlengkapan acara — spesialis konser & festival...')
                                            ->columnSpanFull()
                                            ->helperText('Paragraf pengantar singkat di kolom kiri footer setiap halaman.'),
                                        Textarea::make('site.meta_description')
                                            ->label('Deskripsi SEO Bawaan')
                                            ->rows(3)
                                            ->maxLength(320)
                                            ->live(debounce: 300)
                                            ->hint(fn (?string $state): string => mb_strlen((string) $state).'/160 karakter')
                                            ->hintColor(fn (?string $state): string => mb_strlen((string) $state) > 160 ? 'warning' : 'gray')
                                            ->placeholder('Sewa tenda dan perlengkapan acara di Tangerang & Purwokerto...')
                                            ->columnSpanFull()
                                            ->helperText('Deskripsi pencarian Google cadangan bila suatu halaman belum memiliki Deskripsi SEO sendiri (disarankan maksimal 160 karakter).'),
                                    ]),
                            ]),
                        Tab::make('Kontak & WhatsApp')
                            ->icon(Heroicon::OutlinedPhone)
                            ->schema([
                                Section::make('Informasi Kontak Publik')
                                    ->description('Tampil di footer, kotak ajakan (CTA), serta digunakan untuk semua tombol chat WhatsApp dan telepon.')
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('contact.phone')
                                            ->label('Nomor Telepon Tampilan')
                                            ->required()
                                            ->maxLength(60)
                                            ->placeholder('+62 812-3456-7890')
                                            ->helperText('Format nomor yang dibaca pengunjung di footer dan kotak CTA oranye.'),
                                        TextInput::make('contact.whatsapp')
                                            ->label('Nomor WhatsApp')
                                            ->required()
                                            ->regex('/^62\d{8,13}$/')
                                            ->validationMessages([
                                                'regex' => 'Nomor WhatsApp harus berisi angka saja, diawali 62, dengan panjang 10–15 digit (contoh: 6281234567890).',
                                            ])
                                            ->placeholder('6281234567890')
                                            ->helperText('Angka saja tanpa tanda +, spasi, atau strip, diawali 62 (contoh: 6281234567890). Dipakai untuk tautan wa.me dan tel:.'),
                                        TextInput::make('contact.email')
                                            ->label('Alamat Email')
                                            ->email()
                                            ->maxLength(160)
                                            ->placeholder('halo@pratamajayatenda.id')
                                            ->helperText('Alamat email yang tampil di kolom Kontak pada footer.'),
                                        TextInput::make('contact.hours')
                                            ->label('Jam Operasional')
                                            ->maxLength(120)
                                            ->placeholder('Sen—Sab · 08.00—20.00')
                                            ->helperText('Teks jam kerja yang tampil di website.'),
                                        CheckboxList::make('contact.opening_days')
                                            ->label('Hari Buka (untuk Google)')
                                            ->options([
                                                'Monday' => 'Senin',
                                                'Tuesday' => 'Selasa',
                                                'Wednesday' => 'Rabu',
                                                'Thursday' => 'Kamis',
                                                'Friday' => 'Jumat',
                                                'Saturday' => 'Sabtu',
                                                'Sunday' => 'Minggu',
                                            ])
                                            ->columns(4)
                                            ->columnSpanFull()
                                            ->helperText('Dibaca Google sebagai jam buka resmi bisnis. Samakan dengan Google Business Profile.'),
                                        TimePicker::make('contact.opens_at')
                                            ->label('Jam Buka')
                                            ->seconds(false)
                                            ->placeholder('08:00'),
                                        TimePicker::make('contact.closes_at')
                                            ->label('Jam Tutup')
                                            ->seconds(false)
                                            ->placeholder('20:00'),
                                        TextInput::make('contact.address')
                                            ->label('Alamat / Pusat Operasional')
                                            ->maxLength(255)
                                            ->placeholder('Pusat Tangerang & Cabang Purwokerto (Banyumas)')
                                            ->columnSpanFull()
                                            ->helperText('Tampil di kolom Kontak pada bagian footer website.'),
                                    ]),
                                Section::make('Pesan Otomatis WhatsApp')
                                    ->description('Teks awal yang otomatis terisi saat pengunjung mengklik tombol WhatsApp di website.')
                                    ->columns(1)
                                    ->schema([
                                        Textarea::make('contact.whatsapp_message_consult')
                                            ->label('Pesan Tombol Konsultasi')
                                            ->rows(2)
                                            ->placeholder('Halo Pratama Jaya, saya ingin konsultasi sewa tenda & perlengkapan untuk acara saya.')
                                            ->helperText('Digunakan pada tombol "Konsultasi Gratis" dan kartu statistik di Hero Beranda.'),
                                        Textarea::make('contact.whatsapp_message_quote')
                                            ->label('Pesan Tombol Minta Penawaran')
                                            ->rows(2)
                                            ->placeholder('Halo Pratama Jaya, saya ingin minta penawaran untuk acara saya.')
                                            ->helperText('Digunakan pada tombol WhatsApp di kotak CTA oranye bagian bawah halaman.'),
                                    ]),
                            ]),
                        Tab::make('Media Sosial')
                            ->icon(Heroicon::OutlinedShare)
                            ->schema([
                                Section::make('Tautan Media Sosial')
                                    ->description('Daftar tombol media sosial yang tampil di kolom kiri footer setiap halaman.')
                                    ->schema([
                                        Repeater::make('social.links')
                                            ->label('Daftar Akun Media Sosial')
                                            ->schema([
                                                TextInput::make('label')
                                                    ->label('Nama Platform')
                                                    ->required()
                                                    ->maxLength(60)
                                                    ->placeholder('Instagram')
                                                    ->helperText('Teks yang muncul di tombol media sosial pada footer.'),
                                                TextInput::make('url')
                                                    ->label('URL Profil')
                                                    ->required()
                                                    ->maxLength(500)
                                                    ->placeholder('https://instagram.com/pratamajaya')
                                                    ->helperText('Alamat tautan lengkap menuju akun media sosial (isi "#" jika belum tersedia).'),
                                            ])
                                            ->columns(2)
                                            ->defaultItems(0)
                                            ->reorderable()
                                            ->collapsible()
                                            ->itemLabel(fn (array $state): ?string => $state['label'] ?? null)
                                            ->addActionLabel('Tambah Media Sosial')
                                            ->helperText('Seret untuk mengubah urutan tombol media sosial di footer.'),
                                    ]),
                            ]),
                        Tab::make('SEO & Google')
                            ->icon(Heroicon::OutlinedMagnifyingGlass)
                            ->schema([
                                Section::make('Gambar Saat Dibagikan')
                                    ->description('Gambar pratinjau saat tautan website dibagikan di WhatsApp, Facebook, atau X, juga dipakai sebagai foto bisnis di hasil pencarian Google.')
                                    ->schema([
                                        FileUpload::make('site.og_image')
                                            ->label('Gambar Bagikan Bawaan')
                                            ->image()
                                            ->disk('public')
                                            ->directory('uploads')
                                            ->imageEditor()
                                            ->imageAspectRatio('1.91:1')
                                            ->automaticallyCropImagesToAspectRatio()
                                            ->helperText('Ukuran ideal 1200 × 630 piksel. Halaman layanan otomatis memakai foto layanannya sendiri; bila dikosongkan, dipakai foto Hero Beranda.'),
                                    ]),
                                Section::make('Verifikasi Mesin Pencari')
                                    ->description('Diperlukan sekali saja untuk menghubungkan website ke Google Search Console dan Bing Webmaster Tools, lalu kirim alamat sitemap: '.url('/sitemap.xml'))
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('site.google_site_verification')
                                            ->dehydrateStateUsing(fn (?string $state): ?string => self::extractVerificationCode($state))
                                            ->label('Kode Verifikasi Google')
                                            ->maxLength(255)
                                            ->placeholder('aBcD1234...')
                                            ->helperText('Di Search Console pilih metode "Tag HTML", lalu salin isi atribut content saja (tanpa tag <meta>).'),
                                        TextInput::make('site.bing_site_verification')
                                            ->dehydrateStateUsing(fn (?string $state): ?string => self::extractVerificationCode($state))
                                            ->label('Kode Verifikasi Bing')
                                            ->maxLength(255)
                                            ->placeholder('1A2B3C4D...')
                                            ->helperText('Isi atribut content dari tag msvalidate.01 di Bing Webmaster Tools.'),
                                    ]),
                            ]),
                    ]),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([EmbeddedSchema::make('form')])
                    ->id('form')
                    ->livewireSubmitHandler('save')
                    ->footer([
                        Actions::make($this->getFormActions())
                            ->alignment($this->getFormActionsAlignment())
                            ->key('form-actions'),
                    ]),
            ]);
    }

    /**
     * Save all settings groups while preserving any existing unknown keys.
     */
    public function save(): void
    {
        $data = $this->form->getState();

        foreach (self::GROUPS as $group) {
            $existing = Setting::query()->where('key', $group)->first();
            $existingValue = is_array($existing?->value) ? $existing->value : [];
            $incomingValue = is_array($data[$group] ?? null) ? $data[$group] : [];
            $incomingValue = array_filter(
                $incomingValue,
                static fn (mixed $value, string $key): bool => $value !== null || array_key_exists($key, $existingValue),
                ARRAY_FILTER_USE_BOTH,
            );

            Setting::query()->updateOrCreate(
                ['key' => $group],
                ['value' => array_merge($existingValue, $incomingValue)],
            );
        }

        Notification::make()
            ->title('Pengaturan disimpan')
            ->success()
            ->send();
    }

    /**
     * Accept either the bare code or the whole <meta> tag the search console hands out.
     */
    public static function extractVerificationCode(?string $value): ?string
    {
        $value = trim((string) $value);

        if (preg_match('/content=["\']([^"\']+)["\']/i', $value, $matches) === 1) {
            return $matches[1];
        }

        return $value === '' ? null : $value;
    }

    /**
     * @return array<int, Action>
     */
    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Simpan Pengaturan')
                ->submit('save')
                ->keyBindings(['mod+s']),
        ];
    }
}
