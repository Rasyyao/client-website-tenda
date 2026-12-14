<?php

namespace App\Console\Commands;

use App\Services\ResponsiveImages;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

#[Signature('images:responsive {directory=uploads : Folder on the public disk to scan}')]
#[Description('Create resized WebP copies of uploaded images ahead of time')]
class GenerateResponsiveImages extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(ResponsiveImages $images): int
    {
        $files = collect(Storage::disk('public')->allFiles((string) $this->argument('directory')))
            ->filter(static fn (string $path): bool => preg_match('/\.(jpe?g|png|webp|gif)$/i', $path) === 1)
            ->values();

        $variants = 0;

        $this->withProgressBar($files, function (string $path) use ($images, &$variants): void {
            $variants += $images->generate($path);
        });

        $this->newLine();
        $this->components->info("{$files->count()} images checked, {$variants} variants ready.");

        return self::SUCCESS;
    }
}
