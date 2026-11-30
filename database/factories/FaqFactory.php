<?php

namespace Database\Factories;

use App\Models\Faq;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Faq>
 */
class FaqFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'question' => fake()->randomElement([
                'Apakah harga sewa sudah termasuk pemasangan dan pembongkaran?',
                'Berapa lama waktu pemasangan tenda roder sebelum acara?',
                'Apakah melayani penyewaan di luar area Tangerang dan Purwokerto?',
                'Bagaimana ketentuan uang muka (DP) dan pelunasan sewa?',
                'Apakah tersedia operator standby selama acara berlangsung?',
            ]),
            'answer' => 'Ya, seluruh unit dipasang dan dibongkar oleh tim teknisi kami. Untuk jadwal pemasangan, tim akan berkoordinasi H-1 atau H-2 sesuai skala acara.',
            'faqable_type' => null,
            'faqable_id' => null,
            'sort_order' => 0,
            'is_active' => true,
        ];
    }
}
