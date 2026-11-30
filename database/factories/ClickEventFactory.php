<?php

namespace Database\Factories;

use App\Enums\ClickType;
use App\Models\ClickEvent;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ClickEvent>
 */
class ClickEventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => fake()->randomElement(ClickType::cases()),
            'label' => fake()->randomElement([
                'Konsultasi Gratis',
                'Minta Penawaran',
                'Chat via WhatsApp',
                'Lihat Layanan',
                'Pesan via WhatsApp',
            ]),
            'target' => 'https://wa.me/6281234567890',
            'path' => fake()->randomElement(['/', '/layanan', '/tentang-kami']),
            'visitor_hash' => hash('sha256', fake()->unique()->uuid()),
            'created_at' => now(),
        ];
    }
}
