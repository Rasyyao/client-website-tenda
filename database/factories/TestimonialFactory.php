<?php

namespace Database\Factories;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Testimonial>
 */
class TestimonialFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'role_or_event' => fake()->randomElement([
                'Festival Musik Purwokerto',
                'Expo Otomotif BSD Tangerang',
                'Gathering Korporat Karawaci',
                'Resepsi Pernikahan Baturraden',
                'Wisuda Universitas Jenderal Soedirman',
            ]),
            'quote' => fake()->randomElement([
                'Pemasangan tenda roder sangat rapi, kokoh menghadapi angin, dan selesai tepat waktu sebelum gladi bersih.',
                'Sound system dan lighting panggung bekerja maksimal sepanjang acara tanpa kendala teknis.',
                'Tim Pratama Jaya Teknik sangat responsif sejak survei lokasi hingga pembongkaran.',
            ]),
            'rating' => fake()->numberBetween(4, 5),
            'is_active' => true,
            'sort_order' => 0,
        ];
    }
}
