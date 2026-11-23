<?php

namespace App\Actions;

use App\Enums\RideType;
use App\Enums\TripStatus;
use App\Models\Place;
use App\Models\Trip;
use App\Models\User;
use App\Services\FareCalculator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

// One job, one class: book a ride. Pages, tests and an API can all call the same code.
class RequestRide
{
    public function __construct(private FareCalculator $fares) {}

    public function handle(User $rider, Place $from, Place $to, RideType $type): Trip
    {
        return DB::transaction(function () use ($rider, $from, $to, $type) {
            // lock the rider's row: two quick clicks wait for each other, so they cannot book two rides
            User::whereKey($rider->id)->lockForUpdate()->first();

            if ($rider->ridesTaken()->whereIn('status', TripStatus::active())->exists()) {
                throw ValidationException::withMessages([
                    'form.pickup_place_id' => 'You already have a ride on the way.',
                ]);
            }

            $miles = $this->fares->miles($from, $to);

            return $rider->ridesTaken()->create([
                'ride_type' => $type,
                'status' => TripStatus::Requested,
                'pickup_place_id' => $from->id,
                'dropoff_place_id' => $to->id,
                'distance_miles' => $miles,
                'fare_cents' => $this->fares->fareCents($type, $miles),
            ]);
        });
    }
}
