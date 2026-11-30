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
            'Tentang Kami',
            'Syarat & Ketentuan Sewa',
            'Area Layanan Jabodetabek & Banyumas',
            'Panduan Pemesanan Tenda Event',
        ]);
        $title = $baseTitle.' '.fake()->unique()->numberBetween(1, 9999);

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'blocks' => [],
            'status' => 'draft',
            'published_at' => null,
            'sort_order' => 0,
        ];
    }

    /**
     * Indicate that the page is published.
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => 'published',
            'published_at' => now()->subDay(),
        ]);
    }
}
