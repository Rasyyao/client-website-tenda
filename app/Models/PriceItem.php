<?php

namespace App\Models;

use Database\Factories\PriceItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'service_id',
    'label',
    'area',
    'capacity',
    'group',
    'price',
    'package_price',
    'unit',
    'price_note',
    'is_popular',
    'is_negotiable',
    'sort_order',
])]
class PriceItem extends Model
{
    /** @use HasFactory<PriceItemFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'package_price' => 'integer',
            'is_popular' => 'boolean',
            'is_negotiable' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * Get the service that owns the price item.
     *
     * @return BelongsTo<Service, $this>
     */
    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
