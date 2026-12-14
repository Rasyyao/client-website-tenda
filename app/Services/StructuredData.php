<?php

namespace App\Services;

use App\Models\CoverageLocation;
use App\Models\Service;
use Illuminate\Support\Collection;

/**
 * Builds schema.org JSON-LD nodes for the public site.
 */
class StructuredData
{
    /**
     * @var Collection<int, CoverageLocation>|null
     */
    private ?Collection $coverageLocations = null;

    public function __construct(private SiteContent $site) {}

    public function businessId(): string
    {
        return url('/').'#business';
    }

    public function websiteId(): string
    {
        return url('/').'#website';
    }

    /**
     * The business itself, with every active coverage area and its real-world position.
     *
     * The first hub is the main office; any further hubs are listed as branch departments,
     * each with its own address so local search can match them to their Maps listing.
     *
     * @return array<string, mixed>
     */
    public function business(?string $image = null): array
    {
        $locations = $this->coverageLocations();
        $hubs = $locations->where('is_hub', true)->values();
        $mainHub = $hubs->first();
        $legalName = (string) $this->site->setting('site.legal_name', 'Pratama Jaya Tenda');
        $priceRange = $this->priceRange();
        $openingHours = $this->openingHours();

        $sameAs = collect($this->site->setting('social.links', []))
            ->pluck('url')
            ->filter(static fn (mixed $url): bool => is_string($url) && str_starts_with($url, 'http'))
            ->values()
            ->all();

        $node = [
            '@type' => 'LocalBusiness',
            '@id' => $this->businessId(),
            'name' => $legalName,
            'alternateName' => $this->site->setting('site.name'),
            'description' => $this->site->setting('site.meta_description'),
            'url' => url('/'),
            'logo' => url('/icon-512.png'),
            'image' => $image,
            'telephone' => $this->site->setting('contact.phone'),
            'email' => $this->site->setting('contact.email'),
            'priceRange' => $priceRange,
            'address' => $this->address($mainHub, (string) $this->site->setting('contact.address', '')),
            'geo' => $mainHub ? $this->geo($mainHub) : null,
            'hasMap' => $mainHub?->maps_url,
            'openingHoursSpecification' => $openingHours,
            'areaServed' => $locations
                ->map(fn (CoverageLocation $location): array => [
                    '@type' => 'City',
                    'name' => $location->name,
                    'geo' => $this->geo($location),
                ])
                ->values()
                ->all(),
            'department' => $hubs
                ->skip(1)
                ->map(fn (CoverageLocation $hub): array => $this->clean([
                    '@type' => 'LocalBusiness',
                    '@id' => url('/').'#branch-'.$hub->zone,
                    'name' => $legalName.' '.$hub->name,
                    'url' => url('/'),
                    'image' => $image,
                    'telephone' => $this->site->setting('contact.phone'),
                    'priceRange' => $priceRange,
                    'address' => $this->address($hub),
                    'geo' => $this->geo($hub),
                    'hasMap' => $hub->maps_url,
                    'openingHoursSpecification' => $openingHours,
                    'parentOrganization' => ['@id' => $this->businessId()],
                ]))
                ->values()
                ->all(),
            'sameAs' => $sameAs,
        ];

        return $this->clean($node);
    }

    /**
     * @return array<string, mixed>
     */
    public function website(): array
    {
        return [
            '@type' => 'WebSite',
            '@id' => $this->websiteId(),
            'url' => url('/'),
            'name' => (string) $this->site->setting('site.legal_name', 'Pratama Jaya Tenda'),
            'inLanguage' => 'id-ID',
            'publisher' => ['@id' => $this->businessId()],
        ];
    }

    /**
     * @param  array<string, string>  $crumbs  Ordered map of label => absolute URL.
     * @return array<string, mixed>
     */
    public function breadcrumbs(array $crumbs): array
    {
        $position = 0;

        return [
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($crumbs)
                ->map(static function (string $url, string $name) use (&$position): array {
                    $position++;

                    return [
                        '@type' => 'ListItem',
                        'position' => $position,
                        'name' => $name,
                        'item' => $url,
                    ];
                })
                ->values()
                ->all(),
        ];
    }

    /**
     * Every listed service, so search engines see the full catalogue on one page.
     *
     * @param  iterable<int, Service>  $services
     * @return array<string, mixed>
     */
    public function serviceList(iterable $services, string $name): array
    {
        return [
            '@type' => 'ItemList',
            'name' => $name,
            'itemListElement' => collect($services)
                ->values()
                ->map(static fn (Service $service, int $index): array => [
                    '@type' => 'ListItem',
                    'position' => $index + 1,
                    'name' => $service->name,
                    'url' => route('services.show', $service->slug),
                ])
                ->all(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function aboutPage(string $name, ?string $description = null): array
    {
        return $this->clean([
            '@type' => 'AboutPage',
            '@id' => route('about').'#webpage',
            'url' => route('about'),
            'name' => $name,
            'description' => $description,
            'inLanguage' => 'id-ID',
            'about' => ['@id' => $this->businessId()],
            'isPartOf' => ['@id' => $this->websiteId()],
        ]);
    }

    /**
     * A rentable service with its starting price as an offer.
     *
     * @return array<string, mixed>
     */
    public function service(Service $service, ?string $image = null): array
    {
        $url = route('services.show', $service->slug);

        $node = [
            '@type' => 'Service',
            '@id' => $url.'#service',
            'name' => $service->name,
            'serviceType' => $service->category?->name,
            'description' => $service->meta_description ?: $service->description,
            'url' => $url,
            'image' => $image,
            'provider' => ['@id' => $this->businessId()],
            'areaServed' => $this->coverageLocations()
                ->map(static fn (CoverageLocation $location): array => ['@type' => 'City', 'name' => $location->name])
                ->values()
                ->all(),
            'offers' => $service->starting_price ? [
                '@type' => 'Offer',
                'url' => $url,
                'priceCurrency' => 'IDR',
                'price' => $service->starting_price,
                'availability' => 'https://schema.org/InStock',
                'priceSpecification' => [
                    '@type' => 'UnitPriceSpecification',
                    'price' => $service->starting_price,
                    'priceCurrency' => 'IDR',
                    'unitText' => $service->unit,
                ],
            ] : null,
        ];

        return $this->clean($node);
    }

    /**
     * Wrap nodes into a single JSON-LD document.
     *
     * @param  array<int, array<string, mixed>>  $nodes
     */
    public function toJson(array $nodes): string
    {
        return (string) json_encode(
            ['@context' => 'https://schema.org', '@graph' => array_values($nodes)],
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP,
        );
    }

    /**
     * @return Collection<int, CoverageLocation>
     */
    private function coverageLocations(): Collection
    {
        return $this->coverageLocations ??= CoverageLocation::query()
            ->active()
            ->orderByDesc('is_hub')
            ->orderBy('sort_order')
            ->get();
    }

    /**
     * @return array{'@type': string, latitude: float, longitude: float}
     */
    private function geo(CoverageLocation $location): array
    {
        $coordinates = $location->latitude !== null && $location->longitude !== null
            ? ['latitude' => $location->latitude, 'longitude' => $location->longitude]
            : JavaMapProjection::toCoordinates((float) $location->pin_x, (float) $location->pin_y);

        return [
            '@type' => 'GeoCoordinates',
            'latitude' => round($coordinates['latitude'], 4),
            'longitude' => round($coordinates['longitude'], 4),
        ];
    }

    /**
     * Postal address of a hub, falling back to the free-text contact address when none is filled in.
     *
     * @return array<string, string>
     */
    private function address(?CoverageLocation $hub, string $fallbackStreet = ''): array
    {
        return array_filter([
            '@type' => 'PostalAddress',
            'streetAddress' => $hub?->street_address ?: $fallbackStreet,
            'addressLocality' => $hub?->name,
            'addressRegion' => $hub?->region,
            'postalCode' => $hub?->postal_code,
            'addressCountry' => 'ID',
        ], static fn (?string $value): bool => $value !== null && $value !== '');
    }

    /**
     * @return array<int, array{'@type': string, dayOfWeek: array<int, string>, opens: string, closes: string}>|null
     */
    private function openingHours(): ?array
    {
        $days = array_values(array_filter((array) $this->site->setting('contact.opening_days', []), 'is_string'));
        $opens = $this->site->setting('contact.opens_at');
        $closes = $this->site->setting('contact.closes_at');

        if ($days === [] || ! is_string($opens) || ! is_string($closes) || $opens === '' || $closes === '') {
            return null;
        }

        return [[
            '@type' => 'OpeningHoursSpecification',
            'dayOfWeek' => $days,
            'opens' => substr($opens, 0, 5),
            'closes' => substr($closes, 0, 5),
        ]];
    }

    private function priceRange(): ?string
    {
        $prices = Service::query()->active()->whereNotNull('starting_price')->pluck('starting_price');

        if ($prices->isEmpty()) {
            return null;
        }

        $format = static fn (int $amount): string => 'Rp '.number_format($amount, 0, ',', '.');

        return $format((int) $prices->min()).' – '.$format((int) $prices->max());
    }

    /**
     * Drop null and empty values so the output only contains real data.
     *
     * @param  array<string, mixed>  $node
     * @return array<string, mixed>
     */
    private function clean(array $node): array
    {
        return array_filter($node, static fn (mixed $value): bool => $value !== null && $value !== '' && $value !== []);
    }
}
