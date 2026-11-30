<?php

namespace Tests\Feature;

use App\Enums\ClickType;
use App\Filament\Pages\ManageSiteSettings;
use App\Filament\Pages\Statistics;
use App\Filament\Resources\CoverageLocations\CoverageLocationResource;
use App\Filament\Resources\CoverageLocations\Pages\CreateCoverageLocation;
use App\Filament\Resources\CoverageLocations\Pages\ListCoverageLocations;
use App\Filament\Resources\Pages\Pages\EditPage;
use App\Filament\Resources\Pages\Pages\ListPages;
use App\Filament\Resources\Projects\Pages\CreateProject;
use App\Filament\Resources\Projects\Pages\ListProjects;
use App\Filament\Resources\ServiceCategories\Pages\CreateServiceCategory;
use App\Filament\Resources\ServiceCategories\Pages\ListServiceCategories;
use App\Filament\Resources\Services\Pages\CreateService;
use App\Filament\Resources\Services\Pages\EditService;
use App\Filament\Resources\Services\Pages\ListServices;
use App\Filament\Widgets\ClicksByTypeChart;
use App\Filament\Widgets\QuickStats;
use App\Filament\Widgets\TopClicksTable;
use App\Filament\Widgets\TopPagesTable;
use App\Filament\Widgets\TrafficChart;
use App\Filament\Widgets\TrafficOverview;
use App\Models\ClickEvent;
use App\Models\CoverageLocation;
use App\Models\Page;
use App\Models\PageView;
use App\Models\Project;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Setting;
use App\Models\User;
use Filament\Forms\Components\Repeater;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->seed();
        $this->actingAs(User::factory()->create());
    }

    public function test_guest_is_redirected_to_admin_login(): void
    {
        auth()->logout();

        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_dashboard_has_theme_toggle_and_link_to_the_website(): void
    {
        $this->get('/admin')
            ->assertOk()
            ->assertSee('data-theme-toggle', false)
            ->assertSee('Lihat Website')
            ->assertSee(route('home'), false);
    }

    public function test_quick_stats_widget_shows_content_and_traffic_totals(): void
    {
        PageView::factory()->count(3)->create();

        Livewire::test(QuickStats::class)
            ->assertOk()
            ->assertSee('Layanan Aktif')
            ->assertSee('Kunjungan Hari Ini');
    }

    public function test_statistics_page_and_widgets_load_with_data(): void
    {
        PageView::factory()->count(10)->create();
        ClickEvent::factory()->count(5)->create(['type' => ClickType::Whatsapp, 'label' => 'Konsultasi Gratis']);

        $this->get(Statistics::getUrl())->assertOk()->assertSee('Statistik');

        Livewire::test(TrafficOverview::class)->assertOk()->assertSee('Pengunjung Unik')->assertSee('Klik WhatsApp');
        Livewire::test(TrafficChart::class)->assertOk();
        Livewire::test(ClicksByTypeChart::class)->assertOk();
        Livewire::test(TopPagesTable::class)->assertOk();
        Livewire::test(TopClicksTable::class)->assertOk()->assertSee('Konsultasi Gratis');
    }

    public function test_pages_list_shows_the_fixed_pages_without_create_or_delete(): void
    {
        Livewire::test(ListPages::class)
            ->assertOk()
            ->assertCanSeeTableRecords(Page::query()->get())
            ->assertActionDoesNotExist('create');

        $this->assertEqualsCanonicalizing(
            ['home', 'services', 'about', 'service-detail', 'global'],
            Page::query()->pluck('slug')->all(),
        );
    }

    #[TestWith(['home'])]
    #[TestWith(['services'])]
    #[TestWith(['about'])]
    #[TestWith(['service-detail'])]
    #[TestWith(['global'])]
    public function test_every_page_editor_loads(string $slug): void
    {
        $page = Page::query()->where('slug', $slug)->firstOrFail();

        Livewire::test(EditPage::class, ['record' => $page->getRouteKey()])->assertOk();
    }

    /**
     * Every seeded key must have a form field; otherwise saving would silently drop website content.
     */
    #[TestWith(['home'])]
    #[TestWith(['services'])]
    #[TestWith(['about'])]
    #[TestWith(['service-detail'])]
    #[TestWith(['global'])]
    public function test_saving_a_page_without_changes_keeps_all_content(string $slug): void
    {
        $page = Page::query()->where('slug', $slug)->firstOrFail();
        $original = $page->content;

        Livewire::test(EditPage::class, ['record' => $page->getRouteKey()])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertEquals($original, $page->fresh()->content);
    }

    public function test_saving_a_service_without_changes_keeps_all_fields(): void
    {
        $service = Service::query()->with('priceItems')->firstOrFail();
        $original = $service->toArray();

        Livewire::test(EditService::class, ['record' => $service->getRouteKey()])
            ->call('save')
            ->assertHasNoFormErrors();

        $fresh = $service->fresh(['priceItems'])->toArray();
        unset($original['updated_at'], $fresh['updated_at']);
        foreach ([&$original, &$fresh] as &$snapshot) {
            $snapshot['price_items'] = array_map(
                fn (array $item): array => array_diff_key($item, ['updated_at' => true, 'created_at' => true, 'id' => true, 'sort_order' => true]),
                $snapshot['price_items'],
            );
        }

        $this->assertEquals($original, $fresh);
    }

    public function test_saving_site_settings_without_changes_keeps_all_values(): void
    {
        $original = Setting::query()->pluck('value', 'key')->all();

        Livewire::test(ManageSiteSettings::class)
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertEquals($original, Setting::query()->pluck('value', 'key')->all());
    }

    public function test_editing_home_content_updates_the_website(): void
    {
        $page = Page::query()->where('slug', 'home')->firstOrFail();

        Livewire::test(EditPage::class, ['record' => $page->getRouteKey()])
            ->fillForm(['content' => ['hero' => ['title' => 'Judul Dari Admin']]])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('Judul Dari Admin', $page->fresh()->content['hero']['title']);
        $this->get(route('home'))->assertSee('Judul Dari Admin');
    }

    public function test_site_settings_page_loads_and_saves(): void
    {
        Livewire::test(ManageSiteSettings::class)
            ->assertOk()
            ->fillForm(['contact' => ['phone' => '+62 877-1234-5678']])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('+62 877-1234-5678', Setting::query()->where('key', 'contact')->firstOrFail()->value['phone']);
        $this->get(route('home'))->assertSee('+62 877-1234-5678');
    }

    public function test_site_settings_validates_whatsapp_number(): void
    {
        Livewire::test(ManageSiteSettings::class)
            ->fillForm(['contact' => ['whatsapp' => '0812-abc']])
            ->call('save')
            ->assertHasFormErrors(['contact.whatsapp']);
    }

    public function test_service_category_list_create_and_unique_slug(): void
    {
        Livewire::test(ListServiceCategories::class)
            ->assertOk()
            ->assertCanSeeTableRecords(ServiceCategory::query()->get());

        Livewire::test(CreateServiceCategory::class)
            ->fillForm(['name' => 'Dekorasi', 'slug' => 'dekorasi', 'is_active' => true])
            ->call('create')
            ->assertHasNoFormErrors();

        Livewire::test(CreateServiceCategory::class)
            ->fillForm(['name' => 'Dekorasi Lagi', 'slug' => 'dekorasi'])
            ->call('create')
            ->assertHasFormErrors(['slug' => 'unique']);
    }

    public function test_service_list_and_create_with_price_items(): void
    {
        Livewire::test(ListServices::class)
            ->assertOk()
            ->assertCanSeeTableRecords(Service::query()->get());

        $category = ServiceCategory::query()->firstOrFail();
        $undoRepeaterFake = Repeater::fake();

        Livewire::test(CreateService::class)
            ->fillForm([
                'service_category_id' => $category->id,
                'name' => 'Tenda Dome',
                'slug' => 'tenda-dome',
                'short_name' => 'Tenda Dome',
                'image' => UploadedFile::fake()->image('dome.jpg'),
                'image_alt' => 'Tenda dome putih di lapangan',
                'is_active' => true,
                'priceItems' => [
                    ['label' => 'Dome 10 m', 'area' => '78 m²', 'capacity' => '± 150 orang', 'price' => 1500000, 'package_price' => 4000000],
                ],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $undoRepeaterFake();

        $service = Service::query()->where('slug', 'tenda-dome')->firstOrFail();
        $this->assertStringStartsWith('uploads/', $service->image);
        $this->assertSame(1500000, $service->priceItems()->firstOrFail()->price);
        $this->assertSame(4000000, $service->priceItems()->firstOrFail()->package_price);
    }

    public function test_service_edit_page_loads(): void
    {
        $service = Service::query()->firstOrFail();

        Livewire::test(EditService::class, ['record' => $service->getRouteKey()])->assertOk();
    }

    public function test_project_list_and_create_with_image_upload(): void
    {
        Livewire::test(ListProjects::class)
            ->assertOk()
            ->assertCanSeeTableRecords(Project::query()->get());

        Livewire::test(CreateProject::class)
            ->fillForm([
                'title' => 'Konser Uji',
                'meta' => 'Purwokerto · Tenda Roder',
                'year' => 2026,
                'image' => UploadedFile::fake()->image('konser.jpg'),
                'image_alt' => 'Penonton konser malam',
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $project = Project::query()->where('title', 'Konser Uji')->firstOrFail();
        Storage::disk('public')->assertExists($project->image);
    }

    public function test_project_image_requires_alt_text(): void
    {
        Livewire::test(CreateProject::class)
            ->fillForm(['title' => 'Tanpa Alt', 'year' => 2026, 'image' => UploadedFile::fake()->image('a.jpg')])
            ->call('create')
            ->assertHasFormErrors(['image_alt' => 'required']);
    }

    public function test_coverage_location_list_and_create(): void
    {
        Livewire::test(ListCoverageLocations::class)
            ->assertOk()
            ->assertCanSeeTableRecords(CoverageLocation::query()->get());

        Livewire::test(CreateCoverageLocation::class)
            ->fillForm([
                'name' => 'Brebes',
                'zone' => 'purwokerto',
                'is_hub' => false,
                'pin_x' => 520,
                'pin_y' => 300,
                'label_position' => 'left',
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas(CoverageLocation::class, ['name' => 'Brebes', 'zone' => 'purwokerto']);
    }

    public function test_coverage_location_form_shows_clickable_map_with_other_pins(): void
    {
        $location = CoverageLocation::query()->where('name', 'Purwokerto')->firstOrFail();

        $this->get(CoverageLocationResource::getUrl('edit', ['record' => $location]))
            ->assertOk()
            ->assertSee('data-map-dots', false)
            ->assertSee('tempel koordinat dari Google Maps')
            ->assertSee('Tangerang')
            ->assertSee('data.pin_x', false);
    }

    public function test_site_settings_accepts_a_pasted_verification_meta_tag(): void
    {
        Livewire::test(ManageSiteSettings::class)
            ->fillForm(['site' => ['google_site_verification' => '<meta name="google-site-verification" content="abc123XYZ" />']])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('abc123XYZ', Setting::query()->where('key', 'site')->firstOrFail()->value['google_site_verification']);
    }
}
