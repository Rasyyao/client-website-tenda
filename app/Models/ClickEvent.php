<?php

namespace App\Models;

use App\Enums\ClickType;
use Database\Factories\ClickEventFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Prunable;

#[Fillable([
    'type',
    'label',
    'target',
    'path',
    'visitor_hash',
    'created_at',
])]
class ClickEvent extends Model
{
    /** @use HasFactory<ClickEventFactory> */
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
            'type' => ClickType::class,
            'created_at' => 'datetime',
        ];
    }

    /**
     * Get the prunable model query for records older than 365 days.
     *
     * @return Builder<ClickEvent>
     */
    public function prunable(): Builder
    {
        return static::query()->where('created_at', '<', now()->subDays(365));
    }
}
