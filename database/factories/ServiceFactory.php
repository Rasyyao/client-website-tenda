<?php

namespace Database\Factories;

use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $baseName = fake()->randomElement([
            'Tenda Roder Bentang Lebar',
            'Tenda Sarnafil Kerucut',
            'Tenda Transparan Outdoor',
            'FOH Line Array Sound System',
            'Lighting Moving Head & Beam',
            'Panggung Modular & Rigging',
            'Videotron P3.9 Outdoor',
            'Genset Silent 150 kVA',
        ]);
        $name = $baseName.' '.fake()->unique()->numberBetween(1, 9999);

        return [
            'service_category_id' => ServiceCategory::factory(),
            'name' => $name,
            'slug' => Str::slug($name),
            'excerpt' => 'Paket sewa lengkap termasuk pengantaran, pemasangan, dan pembongkaran oleh kru bersertifikat.',
            'description' => '<p>'.$baseName.' siap mendukung konser musik, festival, pameran expo, acara korporat, hingga resepsi outdoor.</p>',
            'specifications' => [
                ['label' => 'Rangka', 'value' => 'Aluminium 6061 standar event'],
                ['label' => 'Waktu Pasang', 'value' => '1 hari sebelum acara'],
            ],
            'is_featured' => false,
            'is_active' => true,
            'sort_order' => 0,
        ];
    }

    /**
     * Indicate that the service is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes): array => [
            'is_active' => false,
        ]);
    }
}
