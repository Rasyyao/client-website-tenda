<?php

namespace App\Services;

/**
 * Converts between the 1280 × 560 Java dot-map canvas and real latitude/longitude.
 *
 * The canvas uses a linear (equirectangular) projection anchored to the grid drawn on
 * the public map: 106°BT sits at x = 196 and each degree of longitude spans 115.75 px;
 * 6°LS sits at y = 178 and each degree of latitude spans 116 px.
 */
class JavaMapProjection
{
    public const CANVAS_WIDTH = 1280;

    public const CANVAS_HEIGHT = 560;

    public const ORIGIN_X = 196.0;

    public const ORIGIN_LONGITUDE = 106.0;

    public const PIXELS_PER_LONGITUDE_DEGREE = 115.75;

    public const ORIGIN_Y = 178.0;

    public const ORIGIN_LATITUDE = -6.0;

    public const PIXELS_PER_LATITUDE_DEGREE = 116.0;

    /**
     * Distance between neighbouring dots of the Java dot matrix.
     */
    public const DOT_SPACING = 13.0;

    /**
     * Offset of the first dot column/row from the canvas edge.
     */
    public const DOT_OFFSET = 5.5;

    /**
     * Convert a canvas position to real-world coordinates.
     *
     * @return array{latitude: float, longitude: float}
     */
    public static function toCoordinates(float $x, float $y): array
    {
        return [
            'latitude' => round(self::ORIGIN_LATITUDE - (($y - self::ORIGIN_Y) / self::PIXELS_PER_LATITUDE_DEGREE), 5),
            'longitude' => round(self::ORIGIN_LONGITUDE + (($x - self::ORIGIN_X) / self::PIXELS_PER_LONGITUDE_DEGREE), 5),
        ];
    }

    /**
     * Convert real-world coordinates to a canvas position, clamped to the canvas.
     *
     * @return array{x: float, y: float}
     */
    public static function toCanvas(float $latitude, float $longitude): array
    {
        $x = self::ORIGIN_X + (($longitude - self::ORIGIN_LONGITUDE) * self::PIXELS_PER_LONGITUDE_DEGREE);
        $y = self::ORIGIN_Y + ((self::ORIGIN_LATITUDE - $latitude) * self::PIXELS_PER_LATITUDE_DEGREE);

        return [
            'x' => round(min(max($x, 0), self::CANVAS_WIDTH), 1),
            'y' => round(min(max($y, 0), self::CANVAS_HEIGHT), 1),
        ];
    }

    /**
     * Projection constants for client-side use (map picker in the admin panel).
     *
     * @return array{width: int, height: int, originX: float, originLongitude: float, pxPerLongitude: float, originY: float, originLatitude: float, pxPerLatitude: float, dotSpacing: float, dotOffset: float}
     */
    public static function toArray(): array
    {
        return [
            'width' => self::CANVAS_WIDTH,
            'height' => self::CANVAS_HEIGHT,
            'originX' => self::ORIGIN_X,
            'originLongitude' => self::ORIGIN_LONGITUDE,
            'pxPerLongitude' => self::PIXELS_PER_LONGITUDE_DEGREE,
            'originY' => self::ORIGIN_Y,
            'originLatitude' => self::ORIGIN_LATITUDE,
            'pxPerLatitude' => self::PIXELS_PER_LATITUDE_DEGREE,
            'dotSpacing' => self::DOT_SPACING,
            'dotOffset' => self::DOT_OFFSET,
        ];
    }
}
