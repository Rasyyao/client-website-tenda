<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
