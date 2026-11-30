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
            'slug' => Str::slug($name),
            'name' => $name,
            'short_name' => $baseName,
            'kicker' => 'Layanan — '.$baseName,
            'badge' => null,
            'image' => 'uploads/stage-blue.jpg',
            'image_alt' => $baseName.' untuk konser dan acara outdoor',
            'gallery' => ['uploads/stage-blue.jpg'],
            'starting_price' => 85000,
            'unit' => 'm²',
            'show_price' => 'Rp 85rb / m²',
            'summary' => 'termasuk pasang & bongkar oleh kru sendiri',
            'teaser' => 'Paket sewa '.$baseName.' untuk konser, festival, pameran, dan acara korporat.',
            'description' => $baseName.' siap mendukung konser musik, festival, pameran expo, acara korporat, hingga resepsi outdoor.',
            'tags' => ['Unit Milik Sendiri', 'Kru Bersertifikat', 'Tangerang & Purwokerto'],
            'stats' => ['100+ acara', 'Stok siap kirim', 'Tangerang & Purwokerto'],
            'specifications' => [
                ['label' => 'Rangka', 'value' => 'Aluminium 6061 standar event'],
                ['label' => 'Waktu pasang', 'value' => '1 hari'],
            ],
            'price_columns' => ['Tipe & Ukuran', 'Luas', 'Kapasitas & Kegunaan'],
            'price_filters' => [
                ['key' => 'all', 'label' => 'Semua ukuran'],
                ['key' => 'small', 'label' => 'Acara Kecil'],
                ['key' => 'festival', 'label' => 'Konser & Festival'],
            ],
            'addons' => [],
            'is_featured' => false,
            'is_active' => true,
            'sort_order' => 0,
            'meta_title' => null,
            'meta_description' => null,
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
