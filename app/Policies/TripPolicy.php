<?php

namespace App\Policies;

use App\Enums\TripStatus;
use App\Models\Trip;
use App\Models\User;

// Who may do what with a trip, in one place
class TripPolicy
{
    // only riders book rides
    public function create(User $user): bool
    {
        return ! $user->isDriver();
    }

    // a trip is private: only its rider and its driver can see it
    public function view(User $user, Trip $trip): bool
    {
        return $user->id === $trip->rider_id || $user->id === $trip->driver_id;
    }

    // an approved driver who is online can take a ride that is still waiting
    public function accept(User $user, Trip $trip): bool
    {
        return $user->isDriver()
            && $user->driverProfile?->isApproved()
            && $user->driverProfile->is_online
            && $trip->status === TripStatus::Requested;
    }

    // the trip's driver starts and completes it
    public function drive(User $user, Trip $trip): bool
    {
        return $user->id === $trip->driver_id;
    }

    // the rider can cancel until the trip starts
    public function cancel(User $user, Trip $trip): bool
    {
        return $user->id === $trip->rider_id
            && in_array($trip->status, [TripStatus::Requested, TripStatus::Accepted]);
    }

    // the rider rates a finished trip, once
    public function rate(User $user, Trip $trip): bool
    {
        return $user->id === $trip->rider_id
            && $trip->status === TripStatus::Completed
            && $trip->rating === null;
    }
}
