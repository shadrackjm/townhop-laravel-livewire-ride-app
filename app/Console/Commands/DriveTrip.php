<?php

namespace App\Console\Commands;

use App\Actions\AcceptTrip;
use App\Events\DriverMoved;
use App\Models\Place;
use App\Models\Trip;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

// A stand-in for a driver's phone while we build: test the real-time parts with one browser
#[Signature('townhop:drive {trip} {--driver=daniel@townhop.test} {--steps=20} {--delay=1000}')]
#[Description('Accept a trip as a driver, then drive to the pickup and send the position every step')]
class DriveTrip extends Command
{
    public function handle(AcceptTrip $acceptTrip): void
    {
        $trip = Trip::with('pickup')->findOrFail($this->argument('trip'));
        $driver = User::where('email', $this->option('driver'))->firstOrFail();

        $acceptTrip->handle($driver, $trip);
        $this->info("{$driver->name} accepted trip {$trip->id}.");

        $this->driveTo($trip, $driver, $trip->pickup);
        $this->info("{$driver->name} is at {$trip->pickup->name}.");
    }

    // a real app gets the position from the driver's phone GPS; here we move in a straight line, step by step
    private function driveTo(Trip $trip, User $driver, Place $place): void
    {
        $profile = $driver->driverProfile;
        [$fromLat, $fromLng] = [$profile->lat, $profile->lng];
        $steps = (int) $this->option('steps');

        for ($i = 1; $i <= $steps; $i++) {
            usleep((int) $this->option('delay') * 1000);

            $lat = $fromLat + ($place->lat - $fromLat) * $i / $steps;
            $lng = $fromLng + ($place->lng - $fromLng) * $i / $steps;

            $profile->update(['lat' => $lat, 'lng' => $lng]);
            DriverMoved::dispatch($trip->id, $lat, $lng);
        }
    }
}
