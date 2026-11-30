<?php

namespace Database\Factories;

use App\Models\ServiceCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<ServiceCategory>
 */
class ServiceCategoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $baseName = fake()->randomElement([
            'Tenda Roder',
            'Tenda Sarnafil',
            'Sound System',
            'Lighting Panggung',
            'Stage & Rigging',
            'LED Screen',
            'Power & Barikade',
        ]);
        $name = $baseName.' '.fake()->unique()->numberBetween(1, 9999);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'short_description' => 'Perlengkapan sewa profesional untuk konser, pameran, dan acara outdoor.',
            'is_active' => true,
            'sort_order' => 0,
        ];
    }
}
