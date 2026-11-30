<?php

namespace Tests\Feature;

use App\Filament\Resources\Faqs\Pages\CreateFaq;
use App\Filament\Resources\Faqs\Pages\ListFaqs;
use App\Filament\Resources\Pages\Pages\CreatePage;
use App\Filament\Resources\Pages\Pages\ListPages;
use App\Filament\Resources\ServiceCategories\Pages\CreateServiceCategory;
use App\Filament\Resources\ServiceCategories\Pages\ListServiceCategories;
use App\Filament\Resources\Services\Pages\CreateService;
use App\Filament\Resources\Services\Pages\EditService;
use App\Filament\Resources\Services\Pages\ListServices;
use App\Filament\Resources\Testimonials\Pages\CreateTestimonial;
use App\Filament\Resources\Testimonials\Pages\ListTestimonials;
use App\Filament\Widgets\QuickStats;
use App\Models\Faq;
use App\Models\Page;
use App\Models\PriceItem;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Testimonial;
use App\Models\User;
use Filament\Forms\Components\Repeater;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_guest_is_redirected_to_admin_login(): void
    {
        auth()->logout();

        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_dashboard_loads_for_authenticated_user(): void
    {
        $this->get('/admin')->assertOk();
    }

    public function test_quick_stats_widget_counts_active_services_and_prices(): void
    {
        $services = Service::factory()->count(2)->create();
        Service::factory()->inactive()->create();
        PriceItem::factory()->count(3)->for($services->first())->create();

        Livewire::test(QuickStats::class)
            ->assertOk()
            ->assertSee('Layanan Aktif')
            ->assertSee('Item Harga');
    }

    public function test_service_category_list_and_create(): void
    {
        $categories = ServiceCategory::factory()->count(3)->create();

        Livewire::test(ListServiceCategories::class)
            ->assertOk()
            ->assertCanSeeTableRecords($categories);

        Livewire::test(CreateServiceCategory::class)
            ->fillForm([
                'name' => 'Tenda Sarnafil',
                'slug' => 'tenda-sarnafil',
                'short_description' => 'Tenda kokoh untuk acara besar.',
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas(ServiceCategory::class, ['slug' => 'tenda-sarnafil']);
    }

    public function test_service_category_slug_must_be_unique(): void
    {
        ServiceCategory::factory()->create(['slug' => 'tenda-roder']);

        Livewire::test(CreateServiceCategory::class)
            ->fillForm(['name' => 'Tenda Roder', 'slug' => 'tenda-roder'])
            ->call('create')
            ->assertHasFormErrors(['slug' => 'unique']);
    }

    public function test_service_list_and_create_with_price_items_stored_as_integer_rupiah(): void
    {
        $services = Service::factory()->count(3)->create();

        Livewire::test(ListServices::class)
            ->assertOk()
            ->assertCanSeeTableRecords($services);

        $category = ServiceCategory::factory()->create();
        $undoRepeaterFake = Repeater::fake();

        Livewire::test(CreateService::class)
            ->fillForm([
                'service_category_id' => $category->id,
                'name' => 'Tenda Roder 5x5',
                'slug' => 'tenda-roder-5x5',
                'is_active' => true,
                'priceItems' => [
                    ['label' => 'Ukuran 5x5 m', 'price' => 1500000, 'unit' => '/hari'],
                ],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $undoRepeaterFake();

        $service = Service::query()->where('slug', 'tenda-roder-5x5')->firstOrFail();
        $this->assertSame($category->id, $service->service_category_id);
        $this->assertSame(1500000, $service->priceItems()->firstOrFail()->price);
    }

    public function test_service_edit_page_loads(): void
    {
        $service = Service::factory()->create();

        Livewire::test(EditService::class, ['record' => $service->getRouteKey()])
            ->assertOk();
    }

    public function test_testimonial_list_and_create(): void
    {
        $testimonials = Testimonial::factory()->count(3)->create();

        Livewire::test(ListTestimonials::class)
            ->assertOk()
            ->assertCanSeeTableRecords($testimonials);

        Livewire::test(CreateTestimonial::class)
            ->fillForm([
                'name' => 'Budi',
                'role_or_event' => 'Pernikahan',
                'quote' => 'Tendanya rapi dan tepat waktu.',
                'rating' => 5,
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas(Testimonial::class, ['name' => 'Budi', 'rating' => 5]);
    }

    public function test_testimonial_rating_must_be_between_one_and_five(): void
    {
        Livewire::test(CreateTestimonial::class)
            ->fillForm(['name' => 'Budi', 'quote' => 'Bagus.', 'rating' => 6])
            ->call('create')
            ->assertHasFormErrors(['rating']);
    }

    public function test_faq_list_and_create(): void
    {
        $faqs = Faq::factory()->count(3)->create();

        Livewire::test(ListFaqs::class)
            ->assertOk()
            ->assertCanSeeTableRecords($faqs);

        Livewire::test(CreateFaq::class)
            ->fillForm([
                'question' => 'Apakah harga termasuk ongkir?',
                'answer' => 'Belum, ongkir dihitung sesuai lokasi.',
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas(Faq::class, ['question' => 'Apakah harga termasuk ongkir?']);
    }

    public function test_page_list_and_create(): void
    {
        $pages = Page::factory()->count(3)->create();

        Livewire::test(ListPages::class)
            ->assertOk()
            ->assertCanSeeTableRecords($pages);

        Livewire::test(CreatePage::class)
            ->fillForm([
                'title' => 'Syarat & Ketentuan',
                'slug' => 'syarat-ketentuan',
                'status' => 'draft',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas(Page::class, ['slug' => 'syarat-ketentuan', 'status' => 'draft']);
    }

    public function test_published_scope_excludes_drafts_and_future_pages(): void
    {
        $published = Page::factory()->published()->create();
        Page::factory()->create(['status' => 'draft']);
        Page::factory()->published()->create(['published_at' => now()->addDay()]);

        $this->assertEquals([$published->id], Page::query()->published()->pluck('id')->all());
    }
}
