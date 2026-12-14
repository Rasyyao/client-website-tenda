<?php

namespace Tests\Feature;

use App\Services\ResponsiveImages;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ResponsiveImagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    public function test_srcset_lists_webp_variants_no_wider_than_the_source(): void
    {
        $this->storeJpeg('uploads/stage.jpg', 1200, 800);

        $srcset = app(ResponsiveImages::class)->srcset('uploads/stage.jpg');

        $this->assertSame(implode(', ', [
            Storage::disk('public')->url('responsive/uploads/stage-480w.webp').' 480w',
            Storage::disk('public')->url('responsive/uploads/stage-960w.webp').' 960w',
            Storage::disk('public')->url('responsive/uploads/stage-1200w.webp').' 1200w',
        ]), $srcset);

        [$width, $height, $type] = getimagesize(Storage::disk('public')->path('responsive/uploads/stage-480w.webp'));
        $this->assertSame([480, 320, IMAGETYPE_WEBP], [$width, $height, $type]);
    }

    public function test_variants_are_rebuilt_when_the_source_is_replaced(): void
    {
        $images = new ResponsiveImages;
        $this->storeJpeg('uploads/stage.jpg', 1000, 500);
        $images->generate('uploads/stage.jpg');

        $variant = Storage::disk('public')->path('responsive/uploads/stage-480w.webp');
        touch($variant, time() - 3600);
        touch(Storage::disk('public')->path('uploads/stage.jpg'), time());

        $images->generate('uploads/stage.jpg');

        $this->assertGreaterThan(time() - 60, filemtime($variant));
    }

    public function test_missing_external_and_empty_paths_have_no_srcset(): void
    {
        $images = app(ResponsiveImages::class);

        $this->assertNull($images->srcset(null));
        $this->assertNull($images->srcset(''));
        $this->assertNull($images->srcset('uploads/missing.jpg'));
        $this->assertNull($images->srcset('https://example.com/photo.jpg'));
        $this->assertNull($images->srcset('/images/static.jpg'));
    }

    public function test_pages_serve_images_with_srcset(): void
    {
        $this->seed();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('-480w.webp 480w', false)
            ->assertSee('sizes="100vw"', false);
    }

    public function test_command_generates_variants_for_every_upload(): void
    {
        $this->storeJpeg('uploads/a.jpg', 800, 600);
        $this->storeJpeg('uploads/b.jpg', 2000, 1000);

        $this->artisan('images:responsive')->assertSuccessful();

        Storage::disk('public')->assertExists([
            'responsive/uploads/a-480w.webp',
            'responsive/uploads/a-800w.webp',
            'responsive/uploads/b-1600w.webp',
        ]);
    }

    private function storeJpeg(string $path, int $width, int $height): void
    {
        $image = imagecreatetruecolor($width, $height);
        imagefill($image, 0, 0, imagecolorallocate($image, 255, 90, 31));

        ob_start();
        imagejpeg($image);
        Storage::disk('public')->put($path, (string) ob_get_clean());
        imagedestroy($image);
    }
}
