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
            'Tenda Dekorasi',
            'Sound System',
            'Lighting Panggung',
            'Stage & Rigging',
            'LED Videotron',
            'Genset Silent',
            'Barikade Event',
        ]);
        $name = $baseName.' '.fake()->unique()->numberBetween(1, 9999);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'short_description' => 'Perlengkapan sewa profesional untuk konser, pameran, dan acara outdoor.',
            'description' => '<p>Layanan sewa '.$baseName.' berkualitas dengan tim teknisi berpengalaman di Tangerang dan Purwokerto.</p>',
            'icon' => 'heroicon-o-squares-2x2',
            'sort_order' => 0,
            'is_active' => true,
        ];
    }
}
