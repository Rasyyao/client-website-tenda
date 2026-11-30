<?php

namespace Tests\Feature;

use App\Enums\ClickType;
use App\Models\ClickEvent;
use App\Models\PageView;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AnalyticsTest extends TestCase
{
    use RefreshDatabase;

    private const BROWSER = 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_0 like Mac OS X) AppleWebKit/605.1.15 Mobile/15E148 Safari/604.1';

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->seed();
    }

    public function test_visiting_a_public_page_records_an_anonymous_page_view(): void
    {
        $this->withHeaders(['User-Agent' => self::BROWSER, 'Referer' => 'https://www.google.com/search?q=sewa+tenda'])
            ->get(route('services'))
            ->assertOk();

        $view = PageView::query()->sole();
        $this->assertSame('/layanan', $view->path);
        $this->assertSame('services', $view->route_name);
        $this->assertSame('mobile', $view->device);
        $this->assertSame('www.google.com', $view->referrer_host);
        $this->assertSame(64, strlen($view->visitor_hash));
        $this->assertFalse(Schema::hasColumn('page_views', 'ip'));
        $this->assertFalse(Schema::hasColumn('page_views', 'ip_address'));
    }

    public function test_same_visitor_on_the_same_day_gets_the_same_hash(): void
    {
        $this->withHeaders(['User-Agent' => self::BROWSER])->get(route('home'));
        $this->withHeaders(['User-Agent' => self::BROWSER])->get(route('about'));

        $this->assertSame(2, PageView::query()->count());
        $this->assertSame(1, PageView::query()->distinct()->count('visitor_hash'));
    }

    public function test_bots_admins_dnt_and_errors_are_not_tracked(): void
    {
        $this->withHeaders(['User-Agent' => 'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)'])
            ->get(route('home'));
        $this->withHeaders(['User-Agent' => self::BROWSER, 'DNT' => '1'])->get(route('home'));
        $this->withHeaders(['User-Agent' => self::BROWSER])->get(route('services.show', 'tidak-ada'));
        $this->actingAs(User::factory()->create())->withHeaders(['User-Agent' => self::BROWSER])->get(route('home'));
        $this->get('/admin');

        $this->assertSame(0, PageView::query()->count());
    }

    public function test_click_beacon_records_event_without_csrf_token(): void
    {
        $this->withHeaders(['User-Agent' => self::BROWSER])
            ->postJson(route('analytics.click'), [
                'type' => 'whatsapp',
                'label' => 'Konsultasi Gratis',
                'target' => 'https://wa.me/6281234567890',
                'path' => '/',
            ])
            ->assertNoContent();

        $event = ClickEvent::query()->sole();
        $this->assertSame(ClickType::Whatsapp, $event->type);
        $this->assertSame('Konsultasi Gratis', $event->label);
        $this->assertSame('/', $event->path);
    }

    public function test_click_beacon_rejects_unknown_types(): void
    {
        $this->postJson(route('analytics.click'), ['type' => 'hack', 'path' => '/'])
            ->assertUnprocessable();

        $this->assertSame(0, ClickEvent::query()->count());
    }

    public function test_click_beacon_is_rate_limited(): void
    {
        for ($i = 0; $i < 60; $i++) {
            $this->postJson(route('analytics.click'), ['type' => 'phone', 'path' => '/'])->assertNoContent();
        }

        $this->postJson(route('analytics.click'), ['type' => 'phone', 'path' => '/'])->assertTooManyRequests();
    }

    public function test_layout_loads_the_click_tracking_script(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('analytics', false);
    }

    public function test_old_analytics_rows_are_prunable(): void
    {
        PageView::factory()->create(['created_at' => now()->subDays(400)]);
        PageView::factory()->create(['created_at' => now()->subDays(10)]);
        ClickEvent::factory()->create(['created_at' => now()->subDays(400)]);

        $this->artisan('model:prune', ['--model' => [PageView::class, ClickEvent::class]])->assertSuccessful();

        $this->assertSame(1, PageView::query()->count());
        $this->assertSame(0, ClickEvent::query()->count());
    }
}
