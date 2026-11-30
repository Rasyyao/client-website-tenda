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
        $daily = fake()->numberBetween(1500, 35000) * 1000;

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
            'area' => fake()->randomElement(['25 m²', '100 m²', '200 m²', '600 m²']),
            'capacity' => fake()->randomElement([
                '± 200 orang · Gathering & acara kecil',
                '± 400 orang · Resepsi & acara kampus',
                '± 1.200 orang · Konser, expo & wisuda',
            ]),
            'group' => fake()->randomElement(['small', 'medium', 'festival']),
            'price' => $daily,
            'package_price' => (int) round($daily * 2.5),
            'unit' => '/hari',
            'price_note' => null,
            'is_popular' => false,
            'is_negotiable' => false,
            'sort_order' => 0,
        ];
    }
}
