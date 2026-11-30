<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Testimoni')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Klien')
                            ->required()
                            ->maxLength(255)
                            ->helperText('Nama lengkap atau perwakilan instansi klien.'),
                        TextInput::make('role_or_event')
                            ->label('Acara / Instansi')
                            ->maxLength(255)
                            ->helperText('Contoh: Konser Musik Purwokerto atau Pernikahan.'),
                        Textarea::make('quote')
                            ->label('Kutipan Testimoni')
                            ->required()
                            ->rows(4)
                            ->columnSpanFull()
                            ->helperText('Ulasan singkat klien mengenai layanan kami.'),
                        TextInput::make('rating')
                            ->label('Rating')
                            ->numeric()
                            ->integer()
                            ->minValue(1)
                            ->maxValue(5)
                            ->default(5)
                            ->required()
                            ->helperText('Nilai kepuasan antara 1 sampai 5 bintang.'),
                        Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true)
                            ->helperText('Tampilkan testimoni ini di halaman publik.'),
                    ]),
            ]);
    }
}
