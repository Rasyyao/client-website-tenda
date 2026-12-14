<?php

namespace App\Models;

use Database\Factories\CoverageLocationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name',
    'zone',
    'is_hub',
    'pin_x',
    'pin_y',
    'label_position',
    'street_address',
    'postal_code',
    'region',
    'latitude',
    'longitude',
    'maps_url',
    'is_active',
    'sort_order',
])]
class CoverageLocation extends Model
{
    /** @use HasFactory<CoverageLocationFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_hub' => 'boolean',
            'pin_x' => 'float',
            'pin_y' => 'float',
            'latitude' => 'float',
            'longitude' => 'float',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * Scope a query to only include active coverage locations.
     *
     * @param  Builder<CoverageLocation>  $query
     * @return Builder<CoverageLocation>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
