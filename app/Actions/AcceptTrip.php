<?php

namespace App\Actions;

use App\Enums\TripStatus;
use App\Events\TripAccepted;
use App\Models\Trip;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AcceptTrip
{
    public function handle(User $driver, Trip $trip): Trip
    {
        return DB::transaction(function () use ($driver, $trip) {
            // read the trip again and lock it: if two drivers tap "Accept" at the same moment,
            // the second one waits here, then sees that the trip is taken
            $trip = Trip::whereKey($trip->id)->lockForUpdate()->firstOrFail();

            if ($trip->status !== TripStatus::Requested) {
                throw ValidationException::withMessages(['trip' => 'Another driver already took this ride.']);
            }

            $trip->update([
                'driver_id' => $driver->id,
                'status' => TripStatus::Accepted,
                'accepted_at' => now(),
            ]);

            TripAccepted::dispatch($trip);

            return $trip;
        });
    }
}
