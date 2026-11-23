<?php

namespace Database\Factories;

use App\Enums\RideType;
use App\Enums\TripStatus;
use App\Models\Place;
use App\Models\Trip;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Trip>
 */
class TripFactory extends Factory
{
    public function definition(): array
    {
        $type = fake()->randomElement(RideType::cases());
        $miles = fake()->randomFloat(2, 1.5, 9);

        // two different places
        [$pickup, $dropoff] = Place::inRandomOrder()->take(2)->pluck('id')->all();

        return [
            'rider_id' => User::factory(),
            'ride_type' => $type,
            'status' => TripStatus::Requested,
            'pickup_place_id' => $pickup,
            'dropoff_place_id' => $dropoff,
            'distance_miles' => $miles,
            'fare_cents' => max(700, $type->baseFareCents() + (int) round($miles * $type->perMileCents())),
        ];
    }

    public function completed(): static
    {
        return $this->state(function () {
            $at = fake()->dateTimeBetween('-8 weeks', '-1 day');

            return [
                'status' => TripStatus::Completed,
                'accepted_at' => $at,
                'started_at' => $at,
                'completed_at' => $at,
                'rating' => fake()->numberBetween(4, 5),
                'created_at' => $at,
                'updated_at' => $at,
            ];
        });
    }
}
