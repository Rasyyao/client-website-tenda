<?php

namespace Database\Factories;

use App\Models\Setting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Setting>
 */
class SettingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'key' => 'grup_'.fake()->unique()->numberBetween(1, 9999),
            'value' => [
                'name' => 'Pratama Jaya',
                'phone' => '+62 812-3456-7890',
            ],
        ];
    }
}
