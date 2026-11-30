<?php

namespace App\Enums;

enum ClickType: string
{
    case Whatsapp = 'whatsapp';
    case Phone = 'phone';
    case Email = 'email';
    case Cta = 'cta';
    case Service = 'service';
    case Social = 'social';

    /**
     * Get the Indonesian display label for this click type.
     */
    public function label(): string
    {
        return match ($this) {
            self::Whatsapp => 'WhatsApp',
            self::Phone => 'Telepon',
            self::Email => 'Email',
            self::Cta => 'Tombol CTA',
            self::Service => 'Layanan',
            self::Social => 'Media Sosial',
        };
    }
}
