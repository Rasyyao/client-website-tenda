<?php

namespace App\Models;

use Database\Factories\PageViewFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;

#[Fillable([
    'path',
    'route_name',
    'referrer_host',
    'device',
    'visitor_hash',
    'created_at',
])]
class PageView extends Model
{
    /** @use HasFactory<PageViewFactory> */
    use HasFactory, Prunable;

    public const UPDATED_AT = null;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    /**
     * Get the prunable model query for records older than 365 days.
     *
     * @return Builder<PageView>
     */
    public function prunable(): Builder
    {
        return static::query()->where('created_at', '<', now()->subDays(365));
    }
}
