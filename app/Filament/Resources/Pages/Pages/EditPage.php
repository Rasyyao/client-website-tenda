<?php

namespace App\Filament\Resources\Pages\Pages;

use App\Filament\Resources\Pages\PageResource;
use App\Models\Page;
use App\Models\Service;
use Filament\Actions\Action;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditPage extends EditRecord
{
    protected static string $resource = PageResource::class;

    /**
     * @return array<int, Action>
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('preview')
                ->label('Lihat di website')
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray')
                ->url(fn (): string => $this->resolvePublicUrl())
                ->openUrlInNewTab(),
        ];
    }

    /**
     * Resolve the public website URL corresponding to the current fixed page.
     */
    protected function resolvePublicUrl(): string
    {
        $record = $this->getRecord();
        $slug = $record instanceof Page ? $record->slug : null;

        return match ($slug) {
            'services' => route('services'),
            'about' => route('about'),
            'service-detail' => $this->resolveFirstServiceUrl(),
            default => route('home'),
        };
    }

    /**
     * Resolve the first active service URL for previewing shared service-detail labels.
     */
    protected function resolveFirstServiceUrl(): string
    {
        $service = Service::query()
            ->active()
            ->orderBy('sort_order')
            ->first();

        if ($service === null) {
            return route('services');
        }

        return route('services.show', $service->slug);
    }
}
