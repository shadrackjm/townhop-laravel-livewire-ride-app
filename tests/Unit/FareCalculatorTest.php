<?php

use App\Enums\RideType;
use App\Services\FareCalculator;

test('a short ride costs the minimum fare', function () {
    expect((new FareCalculator)->fareCents(RideType::Standard, 1.0))->toBe(700);
});

test('a longer ride costs the base fare plus the price per mile', function () {
    // XL: $4.00 + 6 miles x $2.60
    expect((new FareCalculator)->fareCents(RideType::Xl, 6.0))->toBe(1960);
});

test('the time estimate uses the average city speed', function () {
    expect((new FareCalculator)->minutes(5.0))->toBe(15);
});
