<?php

namespace App\Models;

use App\Services\SiteContent;
use Database\Factories\SettingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'key',
    'value',
])]
class Setting extends Model
{
    /** @use HasFactory<SettingFactory> */
    use HasFactory;

    /**
     * Register model lifecycle hooks to flush cached site content.
     */
    protected static function booted(): void
    {
        static::saved(static function (): void {
            app(SiteContent::class)->flush();
        });

        static::deleted(static function (): void {
            app(SiteContent::class)->flush();
        });
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'value' => 'array',
        ];
    }
}
