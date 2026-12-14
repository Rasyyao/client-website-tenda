<?php

namespace Tests\Feature;

use App\Models\CoverageLocation;
use App\Models\Service;
use App\Models\Setting;
use App\Services\SiteContent;
use Illuminate\Contracts\Http\Kernel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->seed();
    }

    public function test_home_page_has_canonical_social_and_business_metadata(): void
    {
        $response = $this->get(route('home'))
            ->assertOk()
            ->assertSee('<link rel="canonical" href="'.route('home').'">', false)
            ->assertSee('<meta property="og:title"', false)
            ->assertSee('<meta property="og:image"', false)
            ->assertSee('<meta name="twitter:card" content="summary_large_image">', false);

        $types = collect($this->jsonLd($response)['@graph'])->pluck('@type');

        $this->assertContains('LocalBusiness', $types);
        $this->assertContains('WebSite', $types);
    }

    public function test_business_schema_lists_coverage_areas_with_real_coordinates(): void
    {
        $business = collect($this->jsonLd($this->get(route('home')))['@graph'])->firstWhere('@type', 'LocalBusiness');

        $areaNames = collect($business['areaServed'])->pluck('name');
        $this->assertContains('Purwokerto', $areaNames);

        $purwokerto = collect($business['areaServed'])->firstWhere('name', 'Purwokerto');
        $this->assertEqualsWithDelta(-7.42, $purwokerto['geo']['latitude'], 0.2);
        $this->assertEqualsWithDelta(109.24, $purwokerto['geo']['longitude'], 0.2);
    }

    public function test_product_page_has_service_offer_and_breadcrumbs(): void
    {
        $service = Service::query()->active()->whereNotNull('starting_price')->firstOrFail();

        $graph = collect($this->jsonLd($this->get(route('services.show', $service->slug)))['@graph']);

        $serviceNode = $graph->firstWhere('@type', 'Service');
        $this->assertSame($service->name, $serviceNode['name']);
        $this->assertSame('IDR', $serviceNode['offers']['priceCurrency']);
        $this->assertSame($service->starting_price, $serviceNode['offers']['price']);

        $crumbs = collect($graph->firstWhere('@type', 'BreadcrumbList')['itemListElement']);
        $this->assertSame(route('services.show', $service->slug), $crumbs->last()['item']);
        $this->assertCount(3, $crumbs);
    }

    public function test_page_titles_lead_with_the_search_keyword_and_stay_short(): void
    {
        foreach ([route('home'), route('services'), route('about')] as $url) {
            $html = $this->get($url)->getContent();
            preg_match('/<title>(.*?)<\/title>/s', $html, $matches);
            $title = html_entity_decode($matches[1]);

            $this->assertLessThanOrEqual(65, mb_strlen($title), $title);
        }

        $this->get(route('home'))->assertSee('<title>Sewa Tenda Event Tangerang &amp; Purwokerto', false);
    }

    public function test_verification_codes_render_when_configured(): void
    {
        $site = Setting::query()->where('key', 'site')->firstOrFail();
        $site->update(['value' => [...$site->value, 'google_site_verification' => 'google-code-123']]);

        $this->get(route('home'))
            ->assertSee('<meta name="google-site-verification" content="google-code-123">', false);
    }

    public function test_sitemap_lists_public_pages_and_only_active_services(): void
    {
        $inactive = Service::query()->firstOrFail();
        $inactive->update(['is_active' => false]);

        $response = $this->get(route('sitemap'))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee('<loc>'.route('home').'</loc>', false)
            ->assertSee('<loc>'.route('services').'</loc>', false)
            ->assertSee('<loc>'.route('about').'</loc>', false)
            ->assertDontSee('<loc>'.route('services.show', $inactive->slug).'</loc>', false);

        foreach (Service::query()->active()->get() as $service) {
            $response->assertSee('<loc>'.route('services.show', $service->slug).'</loc>', false);
        }

        $this->assertNotFalse(simplexml_load_string($response->getContent()));
    }

    public function test_robots_txt_blocks_admin_and_points_to_sitemap(): void
    {
        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Disallow: /admin')
            ->assertSee('Sitemap: '.route('sitemap'));
    }

    public function test_duplicate_url_spellings_redirect_permanently_to_the_clean_url(): void
    {
        $redirects = [
            '/layanan/' => '/layanan',
            '/tentang-kami/?ref=ig' => '/tentang-kami?ref=ig',
            '/index.php/layanan' => '/layanan',
            '/index.php' => '/',
        ];

        foreach ($redirects as $from => $to) {
            $response = $this->app->make(Kernel::class)->handle(Request::create('http://localhost'.$from));

            $this->assertSame(301, $response->getStatusCode(), $from);
            $this->assertSame('http://localhost'.$to, $response->headers->get('Location'), $from);
        }

        $this->get(route('services'))->assertOk();
    }

    public function test_canonical_drops_query_strings(): void
    {
        $this->get(route('services', ['utm_source' => 'wa']))
            ->assertOk()
            ->assertSee('<link rel="canonical" href="'.route('services').'">', false);
    }

    public function test_meta_descriptions_fit_in_search_snippets(): void
    {
        $service = Service::query()->active()->firstOrFail();
        $service->update(['meta_description' => null, 'description' => str_repeat('Sewa tenda roder untuk konser dan festival. ', 12)]);

        foreach ([route('home'), route('services'), route('about'), route('services.show', $service->slug)] as $url) {
            preg_match('/<meta name="description" content="(.*?)">/', (string) $this->get($url)->getContent(), $matches);

            $this->assertLessThanOrEqual(161, mb_strlen(html_entity_decode($matches[1])), $url);
        }
    }

    public function test_pages_link_crawlable_favicons_instead_of_a_data_uri(): void
    {
        $this->get(route('home'))
            ->assertSee('<link rel="icon" href="'.asset('favicon.ico').'"', false)
            ->assertSee('<link rel="apple-touch-icon" href="'.asset('apple-touch-icon.png').'">', false)
            ->assertDontSee('rel="icon" href="data:', false);

        foreach (['favicon.ico', 'favicon.svg', 'apple-touch-icon.png', 'icon-512.png', 'site.webmanifest'] as $file) {
            $this->assertFileExists(public_path($file));
            $this->assertGreaterThan(0, filesize(public_path($file)), $file);
        }
    }

    public function test_services_page_links_every_active_service_with_its_price(): void
    {
        $response = $this->get(route('services'))->assertOk();

        foreach (Service::query()->active()->get() as $service) {
            $response->assertSee('href="'.route('services.show', $service->slug).'"', false);
        }

        $graph = collect($this->jsonLd($response)['@graph']);
        $list = $graph->firstWhere('@type', 'ItemList');
        $this->assertCount(Service::query()->active()->count(), $list['itemListElement']);
    }

    public function test_footer_links_every_active_service(): void
    {
        $response = $this->get(route('about'))->assertOk();

        foreach (Service::query()->active()->get() as $service) {
            $response->assertSee('href="'.route('services.show', $service->slug).'"', false);
        }
    }

    public function test_business_schema_uses_hub_addresses_opening_hours_and_branches(): void
    {
        $hubs = CoverageLocation::query()->active()->where('is_hub', true)->orderBy('sort_order')->get();
        $this->assertGreaterThanOrEqual(2, $hubs->count());

        $hubs[0]->update([
            'street_address' => 'Jl. Raya Serang No. 12',
            'postal_code' => '15710',
            'region' => 'Banten',
            'latitude' => -6.2275,
            'longitude' => 106.5161,
            'maps_url' => 'https://maps.app.goo.gl/main',
        ]);
        $hubs[1]->update(['street_address' => 'Jl. Gerilya No. 5', 'region' => 'Jawa Tengah']);

        $business = collect($this->jsonLd($this->get(route('home')))['@graph'])->firstWhere('@type', 'LocalBusiness');

        $this->assertSame('Jl. Raya Serang No. 12', $business['address']['streetAddress']);
        $this->assertSame('15710', $business['address']['postalCode']);
        $this->assertSame('Banten', $business['address']['addressRegion']);
        $this->assertEqualsWithDelta(-6.2275, $business['geo']['latitude'], 0.0001);
        $this->assertSame('https://maps.app.goo.gl/main', $business['hasMap']);
        $this->assertSame(url('/icon-512.png'), $business['logo']);
        $this->assertSame('08:00', $business['openingHoursSpecification'][0]['opens']);
        $this->assertContains('Saturday', $business['openingHoursSpecification'][0]['dayOfWeek']);

        $branch = $business['department'][0];
        $this->assertSame('Jl. Gerilya No. 5', $branch['address']['streetAddress']);
        $this->assertSame($hubs[1]->name, $branch['address']['addressLocality']);
    }

    public function test_about_page_has_about_page_schema(): void
    {
        $types = collect($this->jsonLd($this->get(route('about')))['@graph'])->pluck('@type');

        $this->assertContains('AboutPage', $types);
    }

    public function test_sitemap_lists_service_images(): void
    {
        $service = Service::query()->active()->whereNotNull('image')->firstOrFail();

        $this->get(route('sitemap'))
            ->assertOk()
            ->assertSee('xmlns:image="http://www.google.com/schemas/sitemap-image/1.1"', false)
            ->assertSee('<image:loc>'.url((string) app(SiteContent::class)->image($service->image)).'</image:loc>', false);
    }

    public function test_missing_pages_return_a_noindex_404_with_links_back(): void
    {
        $this->get('/layanan/tidak-ada')
            ->assertNotFound()
            ->assertSee('<meta name="robots" content="noindex, follow">', false)
            ->assertSee('href="'.route('services').'"', false);
    }

    /**
     * @return array<string, mixed>
     */
    private function jsonLd(TestResponse $response): array
    {
        preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', (string) $response->getContent(), $matches);
        $this->assertNotEmpty($matches, 'No JSON-LD block found.');

        return json_decode($matches[1], true, flags: JSON_THROW_ON_ERROR);
    }
}
