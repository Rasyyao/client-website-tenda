<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->seed();
    }

    public function test_home_page_shows_every_project(): void
    {
        $response = $this->get(route('home'))
            ->assertOk()
            ->assertSee('data-hscroll', false);

        $projects = Project::query()->where('is_active', true)->get();
        $this->assertNotEmpty($projects);

        foreach ($projects as $project) {
            $response->assertSee($project->title);
        }
    }

    public function test_services_page_lists_every_product_with_detail_link(): void
    {
        $response = $this->get(route('services'))->assertOk();

        $services = Service::query()->where('is_active', true)->get();
        $this->assertNotEmpty($services);

        foreach ($services as $service) {
            $response->assertSee($service->name)
                ->assertSee(route('services.show', $service->slug), false);
        }
    }

    public function test_every_product_page_renders_its_price_list(): void
    {
        foreach (Service::query()->where('is_active', true)->with('priceItems')->get() as $service) {
            $response = $this->get(route('services.show', $service->slug))
                ->assertOk()
                ->assertSee($service->name);

            foreach ($service->priceItems as $row) {
                $response->assertSee($row->label);
            }
        }
    }

    public function test_unknown_product_returns_not_found(): void
    {
        $this->get(route('services.show', 'tidak-ada'))->assertNotFound();
    }

    public function test_about_page_renders_terms_accordion(): void
    {
        $this->get(route('about'))
            ->assertOk()
            ->assertSee('data-accordion', false);
    }
}
