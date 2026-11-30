<?php

namespace Database\Factories;

use App\Models\PriceItem;
use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PriceItem>
 */
class PriceItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'service_id' => Service::factory(),
            'label' => fake()->randomElement([
                'Sarnafil 5 × 5 m',
                'Roder 10 × 10 m',
                'Roder 10 × 20 m',
                'Roder 20 × 30 m',
                'Paket Sound 10.000 W',
                'Paket Lighting Konser',
            ]),
            'price' => fake()->numberBetween(500, 25000) * 1000,
            'unit' => fake()->randomElement(['/hari', '/unit', '/show', '/m²']),
            'price_note' => 'Termasuk pasang & bongkar, belum termasuk ongkir luar kota',
            'is_negotiable' => fake()->boolean(20),
            'sort_order' => 0,
        ];
    }
}
