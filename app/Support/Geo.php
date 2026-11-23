<?php

namespace App\Support;

class Geo
{
    private const EARTH_RADIUS_MILES = 3958.8;

    // the haversine formula: the straight distance between two points on a sphere, like the Earth
    public static function miles(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return 2 * self::EARTH_RADIUS_MILES * asin(sqrt($a));
    }
}
