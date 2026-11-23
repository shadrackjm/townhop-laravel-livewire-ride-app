<?php

namespace Database\Factories;

use App\Models\DriverProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DriverProfile>
 */
class DriverProfileFactory extends Factory
{
    public function definition(): array
    {
        return [
            'car' => fake()->randomElement(['Toyota Camry, silver', 'Honda Accord, black', 'Toyota Prius, white', 'Ford Escape, blue']),
            'plate' => strtoupper(fake()->bothify('?? #####')),
            'approved_at' => now(),
            'is_online' => false,
        ];
    }

    public function notApproved(): static
    {
        return $this->state(fn () => ['approved_at' => null]);
    }

    public function onlineAt(float $lat, float $lng): static
    {
        return $this->state(fn () => ['is_online' => true, 'lat' => $lat, 'lng' => $lng]);
    }
}
