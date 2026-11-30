<?php

namespace App\Filament\Resources\Pages\Schemas;

use App\Filament\Resources\Pages\Schemas\Content\AboutContent;
use App\Filament\Resources\Pages\Schemas\Content\GlobalContent;
use App\Filament\Resources\Pages\Schemas\Content\HomeContent;
use App\Filament\Resources\Pages\Schemas\Content\ServiceDetailContent;
use App\Filament\Resources\Pages\Schemas\Content\ServicesContent;
use App\Models\Page;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class PageForm
{
    public static function configure(Schema $schema): Schema
    {
        $record = $schema->getRecord();
        $slug = $record instanceof Page ? $record->slug : null;

        $sectionTabs = match ($slug) {
            'home' => HomeContent::tabs(),
            'services' => ServicesContent::tabs(),
            'about' => AboutContent::tabs(),
            'service-detail' => ServiceDetailContent::tabs(),
            'global' => GlobalContent::tabs(),
            default => [],
        };

        return $schema
            ->components([
                Section::make('Panduan format judul')
                    ->description('Pada kolom judul yang mendukung pewarnaan: bungkus kata dengan [[teks]] untuk warna oranye, **teks** untuk warna gelap, dan tekan Enter untuk pindah baris.')
                    ->icon(Heroicon::OutlinedInformationCircle)
                    ->compact()
                    ->columnSpanFull(),
                Tabs::make('Bagian Halaman')
                    ->columnSpanFull()
                    ->tabs([
                        ...$sectionTabs,
                        self::seoTab(),
                    ]),
            ]);
    }

    /**
     * Build the shared SEO metadata tab displayed last on every fixed page.
     */
    protected static function seoTab(): Tab
    {
        return Tab::make('SEO')
            ->icon(Heroicon::OutlinedMagnifyingGlass)
            ->schema([
                Section::make('Pengaturan SEO & Judul Browser')
                    ->description('Mengatur judul tab browser dan ringkasan halaman yang tampil di hasil pencarian Google.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->label('Nama Halaman (Admin)')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull()
                            ->helperText('Nama identitas halaman yang tampil di daftar admin ini.'),
                        TextInput::make('meta_title')
                            ->label('Judul SEO (Meta Title)')
                            ->maxLength(60)
                            ->live(debounce: 300)
                            ->placeholder('Kosongkan untuk memakai judul bawaan situs')
                            ->hint(fn (?string $state): string => mb_strlen((string) $state).'/60 karakter')
                            ->hintColor(fn (?string $state): string => mb_strlen((string) $state) > 60 ? 'danger' : 'gray')
                            ->columnSpanFull()
                            ->helperText('Tampil di tab browser dan judul utama hasil pencarian Google (maksimal 60 karakter).'),
                        Textarea::make('meta_description')
                            ->label('Deskripsi SEO (Meta Description)')
                            ->rows(3)
                            ->maxLength(320)
                            ->live(debounce: 300)
                            ->placeholder('Ringkas isi halaman dalam 1–2 kalimat yang menarik klik')
                            ->hint(fn (?string $state): string => mb_strlen((string) $state).'/160 karakter')
                            ->hintColor(fn (?string $state): string => mb_strlen((string) $state) > 160 ? 'warning' : 'gray')
                            ->columnSpanFull()
                            ->helperText('Tampil sebagai cuplikan di bawah judul pada hasil pencarian Google (disarankan maksimal 160 karakter).'),
                    ]),
            ]);
    }
}
