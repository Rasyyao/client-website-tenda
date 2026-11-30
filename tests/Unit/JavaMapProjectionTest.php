<?php

namespace Tests\Unit;

use App\Services\JavaMapProjection;
use PHPUnit\Framework\TestCase;

class JavaMapProjectionTest extends TestCase
{
    public function test_grid_lines_map_to_their_labelled_coordinates(): void
    {
        $this->assertSame(['latitude' => -6.0, 'longitude' => 106.0], JavaMapProjection::toCoordinates(196, 178));
        $this->assertSame(['latitude' => -8.0, 'longitude' => 114.0], JavaMapProjection::toCoordinates(1122, 410));
    }

    public function test_coordinates_round_trip_to_the_same_canvas_position(): void
    {
        $coordinates = JavaMapProjection::toCoordinates(577.5, 330.5);

        $this->assertSame(
            ['x' => 577.5, 'y' => 330.5],
            JavaMapProjection::toCanvas($coordinates['latitude'], $coordinates['longitude']),
        );
    }

    public function test_canvas_position_is_clamped_to_the_map(): void
    {
        $this->assertSame(['x' => 0.0, 'y' => 560.0], JavaMapProjection::toCanvas(-12.0, 100.0));
    }
}
