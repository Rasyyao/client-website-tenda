<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Service;
use App\Services\SiteContent;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    /**
     * XML sitemap of every public, indexable URL.
     */
    public function sitemap(SiteContent $site): Response
    {
        $pageUpdates = Page::query()->pluck('updated_at', 'slug');
        $globalUpdatedAt = $pageUpdates->get('global');

        $imageUrls = static fn (mixed ...$paths): array => collect($paths)
            ->flatten()
            ->filter(static fn (mixed $path): bool => is_string($path) && trim($path) !== '')
            ->map(static fn (string $path): string => url((string) $site->image($path)))
            ->unique()
            ->values()
            ->all();

        $latest = static fn (mixed ...$dates): ?string => collect($dates)
            ->filter()
            ->max()
            ?->toAtomString();

        $urls = [
            ['loc' => route('home'), 'lastmod' => $latest($pageUpdates->get('home'), $globalUpdatedAt), 'priority' => '1.0', 'images' => $imageUrls($site->content('home', 'hero.background_image'))],
            ['loc' => route('services'), 'lastmod' => $latest($pageUpdates->get('services'), $globalUpdatedAt), 'priority' => '0.9'],
            ['loc' => route('about'), 'lastmod' => $latest($pageUpdates->get('about'), $globalUpdatedAt), 'priority' => '0.6'],
        ];

        Service::query()
            ->active()
            ->orderBy('sort_order')
            ->get(['slug', 'image', 'gallery', 'updated_at'])
            ->each(function (Service $service) use (&$urls, $latest, $pageUpdates, $imageUrls): void {
                $urls[] = [
                    'loc' => route('services.show', $service->slug),
                    'lastmod' => $latest($service->updated_at, $pageUpdates->get('service-detail')),
                    'priority' => '0.8',
                    'images' => $imageUrls($service->image, $service->gallery ?? []),
                ];
            });

        return response()
            ->view('seo.sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    /**
     * Crawl rules: keep the admin panel and analytics beacon out of search results.
     */
    public function robots(): Response
    {
        $lines = [
            'User-agent: *',
            'Disallow: /admin',
            'Disallow: /t/',
            '',
            'Sitemap: '.route('sitemap'),
        ];

        return response(implode("\n", $lines)."\n")
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}
