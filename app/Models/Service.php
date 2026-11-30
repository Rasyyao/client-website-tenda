<?php

namespace App\Models;

use Database\Factories\ServiceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'service_category_id',
    'slug',
    'name',
    'short_name',
    'kicker',
    'badge',
    'image',
    'image_alt',
    'gallery',
    'starting_price',
    'unit',
    'show_price',
    'summary',
    'teaser',
    'description',
    'tags',
    'stats',
    'specifications',
    'price_columns',
    'price_filters',
    'addons',
    'is_featured',
    'is_active',
    'sort_order',
    'meta_title',
    'meta_description',
])]
class Service extends Model
{
    /** @use HasFactory<ServiceFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'gallery' => 'array',
            'starting_price' => 'integer',
            'tags' => 'array',
            'stats' => 'array',
            'specifications' => 'array',
            'price_columns' => 'array',
            'price_filters' => 'array',
            'addons' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * Get the category that owns the service.
     *
     * @return BelongsTo<ServiceCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }

    /**
     * Get the price items for the service ordered by sort order.
     *
     * @return HasMany<PriceItem, $this>
     */
    public function priceItems(): HasMany
    {
        return $this->hasMany(PriceItem::class)->orderBy('sort_order');
    }

    /**
     * Scope a query to only include active services.
     *
     * @param  Builder<Service>  $query
     * @return Builder<Service>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
