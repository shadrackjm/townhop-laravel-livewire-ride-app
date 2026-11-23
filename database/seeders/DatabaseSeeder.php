<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\DriverProfile;
use App\Models\Trip;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call(PlaceSeeder::class);

        // riders (every password is "password")
        $maya = User::factory()->create(['name' => 'Maya Johnson', 'email' => 'maya@townhop.test']);
        User::factory()->create(['name' => 'Chris Walker', 'email' => 'chris@townhop.test']);

        // drivers: Daniel is online near Union Station, Sofia is offline, Marcus waits for approval
        $daniel = User::factory()->driver()->create(['name' => 'Daniel Kim', 'email' => 'daniel@townhop.test']);
        DriverProfile::factory()->for($daniel)->onlineAt(41.8790, -87.6395)
            ->create(['car' => 'Toyota Camry, silver', 'plate' => 'TH 4821']);

        $sofia = User::factory()->driver()->create(['name' => 'Sofia Ramirez', 'email' => 'sofia@townhop.test']);
        DriverProfile::factory()->for($sofia)->create(['car' => 'Honda Accord, black', 'plate' => 'TH 1177']);

        $marcus = User::factory()->driver()->create(['name' => 'Marcus Lee', 'email' => 'marcus@townhop.test']);
        DriverProfile::factory()->for($marcus)->notApproved()->create(['car' => 'Ford Escape, blue', 'plate' => 'TH 9034']);

        // Maya's past rides, for the trip history
        Trip::factory(24)->completed()
            ->state(fn () => ['rider_id' => $maya->id, 'driver_id' => fake()->randomElement([$daniel->id, $sofia->id])])
            ->create();
    }
}
