<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->randomElement([
            'Festival Musik & Konser Malam',
            'Expo & Pameran Otomotif',
            'Gathering & Awarding Korporat',
            'Wisuda & Dies Natalis Universitas',
            'Pameran & Bazar UMKM Daerah',
        ]);
        $meta = fake()->randomElement([
            'Purwokerto · Tenda Roder + Stage + Lighting',
            'Tangerang · Tenda Roder + FOH Sound + Barikade',
            'BSD Tangerang Selatan · Tenda Roder 20 × 40 + LED',
            'Banyumas · Tenda + Full Produksi Panggung',
        ]);

        return [
            'title' => $title,
            'meta' => $meta,
            'year' => fake()->numberBetween(2022, 2026),
            'image' => 'uploads/stage-blue.jpg',
            'image_alt' => $title.' — '.$meta,
            'is_active' => true,
            'sort_order' => 0,
        ];
    }
}
