<?php

namespace App\Console\Commands;

use App\Actions\AcceptTrip;
use App\Models\Trip;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

// A stand-in for a driver's phone while we build: test the real-time parts with one browser
#[Signature('townhop:drive {trip} {--driver=daniel@townhop.test}')]
#[Description('Accept a trip as a driver, like tapping Accept in the driver app')]
class DriveTrip extends Command
{
    public function handle(AcceptTrip $acceptTrip): void
    {
        $trip = Trip::findOrFail($this->argument('trip'));
        $driver = User::where('email', $this->option('driver'))->firstOrFail();

        $acceptTrip->handle($driver, $trip);

        $this->info("{$driver->name} accepted trip {$trip->id}.");
    }
}
