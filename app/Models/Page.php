<?php

namespace App\Models;

use App\Services\SiteContent;
use Database\Factories\PageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'slug',
    'title',
    'content',
    'meta_title',
    'meta_description',
])]
class Page extends Model
{
    /** @use HasFactory<PageFactory> */
    use HasFactory;

    /**
     * Register model lifecycle hooks to flush cached page content.
     */
    protected static function booted(): void
    {
        static::saved(static function (Page $page): void {
            app(SiteContent::class)->flush($page->slug);
        });

        static::deleted(static function (Page $page): void {
            app(SiteContent::class)->flush($page->slug);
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
            'content' => 'array',
        ];
    }
}
