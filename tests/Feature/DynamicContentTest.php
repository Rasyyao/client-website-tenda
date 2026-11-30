<?php

namespace Tests\Feature;

use App\Models\CoverageLocation;
use App\Models\Page;
use App\Models\PriceItem;
use App\Models\Project;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Setting;
use App\Services\SiteContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DynamicContentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->seed();
    }

    public function test_seeder_reproduces_the_original_site_copy(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Dari tenda acara')
            ->assertSee('<span class="text-brand">konser besar.</span>', false)
            ->assertSee('Kami bukan sekadar rental tenda dan alat.');

        $this->get(route('services'))->assertOk()->assertSee('Layanan');
        $this->get(route('about'))->assertOk()->assertSee('Pemesanan & uang muka');
    }

    public function test_seeder_copies_images_to_the_public_disk(): void
    {
        $project = Project::query()->firstOrFail();

        $this->assertStringStartsWith('uploads/', $project->image);
        Storage::disk('public')->assertExists($project->image);
    }

    public function test_home_hero_title_is_editable(): void
    {
        $page = Page::query()->where('slug', 'home')->firstOrFail();
        $content = $page->content;
        $content['hero']['title'] = "Judul baru\n[[Sorotan uji]]";
        $page->update(['content' => $content]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Judul baru<br><span class="text-brand">Sorotan uji</span>', false)
            ->assertDontSee('Dari tenda acara');
    }

    public function test_about_page_text_is_editable(): void
    {
        $page = Page::query()->where('slug', 'about')->firstOrFail();
        $content = $page->content;
        $content['terms']['items'][0]['title'] = 'Ketentuan Uji Coba';
        $page->update(['content' => $content]);

        $this->get(route('about'))->assertOk()->assertSee('Ketentuan Uji Coba');
    }

    public function test_contact_settings_drive_footer_and_whatsapp_links(): void
    {
        Setting::query()->where('key', 'contact')->firstOrFail()->update([
            'value' => [
                ...Setting::query()->where('key', 'contact')->firstOrFail()->value,
                'phone' => '+62 899-0000-1111',
                'whatsapp' => '6289900001111',
            ],
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('+62 899-0000-1111')
            ->assertSee('https://wa.me/6289900001111', false);
    }

    public function test_site_name_setting_drives_title_and_logo(): void
    {
        $setting = Setting::query()->where('key', 'site')->firstOrFail();
        $setting->update(['value' => [...$setting->value, 'name' => 'Nama Uji', 'legal_name' => 'Nama Legal Uji']]);

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Nama Uji')
            ->assertSee('Nama Legal Uji');
    }

    public function test_global_navigation_labels_are_editable(): void
    {
        $page = Page::query()->where('slug', 'global')->firstOrFail();
        $content = $page->content;
        $content['nav']['contact_label'] = 'Hubungi Uji';
        $page->update(['content' => $content]);

        $this->get(route('home'))->assertOk()->assertSee('Hubungi Uji');
    }

    public function test_only_active_projects_are_shown_and_uploaded_images_resolve(): void
    {
        Project::factory()->create(['title' => 'Proyek Aktif Uji', 'image' => 'uploads/uji.jpg']);
        Project::factory()->create(['title' => 'Proyek Nonaktif Uji', 'is_active' => false]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Proyek Aktif Uji')
            ->assertSee(Storage::disk('public')->url('uploads/uji.jpg'), false)
            ->assertDontSee('Proyek Nonaktif Uji');
    }

    public function test_new_service_gets_listing_and_detail_page_with_prices(): void
    {
        $service = Service::factory()
            ->for(ServiceCategory::factory(), 'category')
            ->create(['name' => 'Layanan Uji Coba', 'slug' => 'layanan-uji-coba']);
        PriceItem::factory()->for($service)->create(['label' => 'Paket Uji 9 × 9 m', 'price' => 1234000]);

        $this->get(route('services'))->assertOk()->assertSee('Layanan Uji Coba');

        $this->get(route('services.show', 'layanan-uji-coba'))
            ->assertOk()
            ->assertSee('Layanan Uji Coba')
            ->assertSee('Paket Uji 9 × 9 m');
    }

    public function test_inactive_service_is_hidden_and_its_page_returns_not_found(): void
    {
        Service::factory()->inactive()->create(['name' => 'Layanan Tersembunyi', 'slug' => 'layanan-tersembunyi']);

        $this->get(route('services'))->assertOk()->assertDontSee('Layanan Tersembunyi');
        $this->get(route('services.show', 'layanan-tersembunyi'))->assertNotFound();
    }

    public function test_coverage_locations_render_on_home_map(): void
    {
        CoverageLocation::factory()->create(['name' => 'Kota Uji', 'zone' => 'tangerang', 'is_hub' => false]);

        $this->get(route('home'))->assertOk()->assertSee('data-name="Kota Uji"', false);
    }

    public function test_rich_text_escapes_html_and_applies_highlight_syntax(): void
    {
        $html = (string) app(SiteContent::class)->rich("Baris <b>satu</b>\n[[oranye]] dan **gelap**");

        $this->assertSame(
            'Baris &lt;b&gt;satu&lt;/b&gt;<br><span class="text-brand">oranye</span> dan <span class="text-ink">gelap</span>',
            $html,
        );
    }

    public function test_saving_content_flushes_the_cache(): void
    {
        $this->get(route('home'))->assertOk();

        $page = Page::query()->where('slug', 'home')->firstOrFail();
        $content = $page->content;
        $content['hero']['title'] = 'Setelah Cache';
        $page->update(['content' => $content]);

        $this->get(route('home'))->assertOk()->assertSee('Setelah Cache');
    }
}
