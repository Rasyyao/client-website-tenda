<?php

namespace Database\Factories;

use App\Models\CoverageLocation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CoverageLocation>
 */
class CoverageLocationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                'Tangerang',
                'Tangerang Selatan',
                'Serang',
                'Purwokerto',
                'Banyumas',
                'Purbalingga',
                'Cilacap',
                'Kebumen',
            ]),
            'zone' => fake()->randomElement(['tangerang', 'purwokerto']),
            'is_hub' => false,
            'pin_x' => fake()->randomFloat(1, 170, 640),
            'pin_y' => fake()->randomFloat(1, 190, 380),
            'label_position' => fake()->randomElement(['above', 'below', 'left', 'right']),
            'is_active' => true,
            'sort_order' => 0,
        ];
    }
}
