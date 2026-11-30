<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\PriceItem;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (! User::query()->where('email', 'test@example.com')->exists()) {
            User::factory()->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);
        }

        $products = config('site.products');

        if (is_array($products)) {
            $categoryNames = config('site.categories', []);
            $categoryOrder = 0;
            $serviceOrder = 0;

            foreach ($products as $slug => $product) {
                $categorySlug = (string) ($product['category'] ?? 'umum');
                $categoryName = (string) ($categoryNames[$categorySlug] ?? Str::headline($categorySlug));

                $category = ServiceCategory::query()->firstOrCreate(
                    ['slug' => $categorySlug],
                    [
                        'name' => $categoryName,
                        'short_description' => $product['kicker'] ?? null,
                        'sort_order' => $categoryOrder++,
                        'is_active' => true,
                    ],
                );

                $specifications = [];
                foreach (($product['specs'] ?? []) as $label => $value) {
                    $specifications[] = [
                        'label' => (string) $label,
                        'value' => (string) $value,
                    ];
                }

                $service = Service::query()->firstOrCreate(
                    [
                        'service_category_id' => $category->id,
                        'slug' => (string) $slug,
                    ],
                    [
                        'name' => (string) ($product['name'] ?? Str::headline((string) $slug)),
                        'excerpt' => $product['teaser'] ?? $product['summary'] ?? null,
                        'description' => $product['description'] ?? null,
                        'specifications' => $specifications,
                        'is_featured' => ! empty($product['badge']),
                        'is_active' => true,
                        'sort_order' => $serviceOrder++,
                    ],
                );

                if ($service->priceItems()->doesntExist()) {
                    foreach (($product['prices'] ?? []) as $priceOrder => $priceData) {
                        $dailyPrice = $priceData['daily'] ?? null;
                        $noteParts = array_filter([
                            $priceData['area'] ?? null,
                            $priceData['capacity'] ?? null,
                            $dailyPrice === null ? 'Hubungi kami untuk penawaran khusus' : null,
                        ]);

                        PriceItem::query()->create([
                            'service_id' => $service->id,
                            'label' => (string) ($priceData['label'] ?? 'Paket Standar'),
                            'price' => is_numeric($dailyPrice) ? (int) $dailyPrice : 0,
                            'unit' => '/hari',
                            'price_note' => implode(' · ', $noteParts) ?: null,
                            'is_negotiable' => $dailyPrice === null,
                            'sort_order' => $priceOrder,
                        ]);
                    }
                }
            }
        }

        if (Testimonial::query()->count() === 0) {
            Testimonial::factory()->count(5)->create();
        }

        if (Faq::query()->count() === 0) {
            Faq::factory()->count(5)->create();
        }
    }
}
