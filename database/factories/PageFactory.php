<?php

namespace Database\Factories;

use App\Models\Page;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Page>
 */
class PageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $baseTitle = fake()->randomElement([
            'Beranda Utama',
            'Layanan & Harga',
            'Tentang Kami',
            'Detail Layanan',
            'Pengaturan Global',
        ]);
        $title = $baseTitle.' '.fake()->unique()->numberBetween(1, 9999);

        return [
            'slug' => Str::slug($title),
            'title' => $title,
            'content' => [],
            'meta_title' => $title,
            'meta_description' => 'Informasi resmi Pratama Jaya Tenda untuk sewa tenda dan perlengkapan acara.',
        ];
    }
}
