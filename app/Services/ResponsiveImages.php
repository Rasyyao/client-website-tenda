<?php

namespace App\Services;

use GdImage;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Builds resized WebP copies of uploaded images so browsers download only the size they display.
 *
 * Variants live next to the uploads on the public disk under "responsive/" and are created on
 * first use (or ahead of time with `php artisan images:responsive`). A variant is rebuilt when
 * its source file is replaced.
 */
class ResponsiveImages
{
    /**
     * @var array<int, int>
     */
    public const WIDTHS = [480, 960, 1600];

    private const QUALITY = 78;

    /**
     * @var array<string, string|null>
     */
    private array $resolved = [];

    /**
     * A srcset of WebP variants for a stored image, or null when none can be made.
     */
    public function srcset(?string $path): ?string
    {
        if (! $this->isStoredUpload($path)) {
            return null;
        }

        return $this->resolved[$path] ??= $this->buildSrcset($path);
    }

    /**
     * Create any missing variants for a stored image.
     *
     * @return int Number of variants available for the image.
     */
    public function generate(string $path): int
    {
        $srcset = $this->buildSrcset($path);

        return $srcset === null ? 0 : count(explode(', ', $srcset));
    }

    /**
     * @return array<int, int>
     */
    public function widthsFor(int $sourceWidth): array
    {
        $widths = array_filter(self::WIDTHS, static fn (int $width): bool => $width < $sourceWidth);
        $widths[] = min($sourceWidth, max(self::WIDTHS));

        return array_values(array_unique($widths));
    }

    public function variantPath(string $path, int $width): string
    {
        $directory = pathinfo($path, PATHINFO_DIRNAME);
        $directory = $directory === '.' ? '' : $directory.'/';

        return 'responsive/'.$directory.pathinfo($path, PATHINFO_FILENAME).'-'.$width.'w.webp';
    }

    private function buildSrcset(string $path): ?string
    {
        $disk = $this->disk();

        if (! $disk->exists($path)) {
            return null;
        }

        $sourcePath = $disk->path($path);
        $dimensions = @getimagesize($sourcePath);

        if ($dimensions === false || $dimensions[0] < 1) {
            return null;
        }

        $source = null;
        $entries = [];

        try {
            foreach ($this->widthsFor($dimensions[0]) as $width) {
                $variant = $this->variantPath($path, $width);
                $variantPath = $disk->path($variant);

                if (! is_file($variantPath) || filemtime($variantPath) < filemtime($sourcePath)) {
                    $source ??= $this->load($sourcePath);

                    if ($source === null || ! $this->write($source, $variantPath, $width)) {
                        return null;
                    }
                }

                $entries[] = $disk->url($variant).' '.$width.'w';
            }
        } finally {
            if ($source instanceof GdImage) {
                imagedestroy($source);
            }
        }

        return implode(', ', $entries);
    }

    private function load(string $sourcePath): ?GdImage
    {
        try {
            $contents = file_get_contents($sourcePath);
            $image = $contents === false ? false : @imagecreatefromstring($contents);
        } catch (Throwable) {
            return null;
        }

        if (! $image instanceof GdImage) {
            return null;
        }

        imagepalettetotruecolor($image);

        return $image;
    }

    private function write(GdImage $source, string $target, int $width): bool
    {
        $sourceWidth = imagesx($source);
        $sourceHeight = imagesy($source);
        $height = max(1, (int) round($sourceHeight * $width / $sourceWidth));
        $resized = imagecreatetruecolor($width, $height);

        if (! $resized instanceof GdImage) {
            return false;
        }

        imagealphablending($resized, false);
        imagesavealpha($resized, true);
        imagecopyresampled($resized, $source, 0, 0, 0, 0, $width, $height, $sourceWidth, $sourceHeight);

        if (! is_dir(dirname($target))) {
            mkdir(dirname($target), 0755, true);
        }

        $written = imagewebp($resized, $target, self::QUALITY);
        imagedestroy($resized);

        return $written;
    }

    private function isStoredUpload(?string $path): bool
    {
        return $path !== null
            && trim($path) !== ''
            && ! str_starts_with($path, 'http://')
            && ! str_starts_with($path, 'https://')
            && ! str_starts_with($path, '/')
            && config('filesystems.disks.public.driver') === 'local'
            && function_exists('imagewebp');
    }

    private function disk(): Filesystem
    {
        return Storage::disk('public');
    }
}
