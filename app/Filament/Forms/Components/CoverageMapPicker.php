<?php

namespace App\Filament\Forms\Components;

use App\Models\CoverageLocation;
use App\Services\JavaMapProjection;
use Filament\Forms\Components\Field;

/**
 * Click-to-place pin picker on the Java dot map. It writes into sibling X/Y fields
 * instead of holding state of its own.
 */
class CoverageMapPicker extends Field
{
    protected string $view = 'filament.forms.components.coverage-map-picker';

    protected string $xField = 'pin_x';

    protected string $yField = 'pin_y';

    protected function setUp(): void
    {
        parent::setUp();

        $this->dehydrated(false);
    }

    public function xField(string $name): static
    {
        $this->xField = $name;

        return $this;
    }

    public function yField(string $name): static
    {
        $this->yField = $name;

        return $this;
    }

    public function getXStatePath(): string
    {
        return $this->resolveRelativeStatePath($this->xField);
    }

    public function getYStatePath(): string
    {
        return $this->resolveRelativeStatePath($this->yField);
    }

    /**
     * Projection constants used by the picker to convert clicks to coordinates.
     *
     * @return array<string, int|float>
     */
    public function getProjection(): array
    {
        return JavaMapProjection::toArray();
    }

    /**
     * Other saved locations, drawn faintly as a reference while placing this pin.
     *
     * @return array<int, array{name: string, x: float, y: float, isHub: bool}>
     */
    public function getReferencePins(): array
    {
        $currentKey = $this->getRecord()?->getKey();

        return CoverageLocation::query()
            ->when($currentKey !== null, fn ($query) => $query->whereKeyNot($currentKey))
            ->orderBy('sort_order')
            ->get(['id', 'name', 'pin_x', 'pin_y', 'is_hub'])
            ->map(static fn (CoverageLocation $location): array => [
                'name' => $location->name,
                'x' => (float) $location->pin_x,
                'y' => (float) $location->pin_y,
                'isHub' => $location->is_hub,
            ])
            ->all();
    }
}
