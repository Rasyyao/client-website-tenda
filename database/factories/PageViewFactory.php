<?php

namespace Database\Factories;

use App\Models\PageView;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PageView>
 */
class PageViewFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $routes = [
            '/' => 'home',
            '/layanan' => 'services',
            '/tentang-kami' => 'about',
        ];
        $path = fake()->randomElement(array_keys($routes));

        return [
            'path' => $path,
            'route_name' => $routes[$path],
            'referrer_host' => fake()->optional(0.6)->randomElement([
                'www.google.com',
                'www.instagram.com',
                'm.facebook.com',
            ]),
            'device' => fake()->randomElement(['desktop', 'mobile', 'tablet']),
            'visitor_hash' => hash('sha256', fake()->unique()->uuid()),
            'created_at' => now(),
        ];
    }
}
