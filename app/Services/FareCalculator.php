<?php

namespace App\Services;

use App\Enums\RideType;
use App\Models\Place;

// All the price maths in one class: easy to read, easy to test, used by every page that needs a price
class FareCalculator
{
    // streets are not straight lines: a route in a city is about 30% longer than the straight distance
    private const ROAD_FACTOR = 1.3;

    private const MINIMUM_FARE_CENTS = 700;

    // average speed in the city, for the time estimate
    private const CITY_MPH = 20;

    public function miles(Place $from, Place $to): float
    {
        // the haversine formula: the distance between two points on a sphere, like the Earth
        $earthRadiusMiles = 3958.8;
        $dLat = deg2rad($to->lat - $from->lat);
        $dLng = deg2rad($to->lng - $from->lng);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($from->lat)) * cos(deg2rad($to->lat)) * sin($dLng / 2) ** 2;

        return round(2 * $earthRadiusMiles * asin(sqrt($a)) * self::ROAD_FACTOR, 2);
    }

    public function minutes(float $miles): int
    {
        return (int) ceil($miles / self::CITY_MPH * 60);
    }

    public function fareCents(RideType $type, float $miles): int
    {
        return max(self::MINIMUM_FARE_CENTS, $type->baseFareCents() + (int) round($miles * $type->perMileCents()));
    }
}
