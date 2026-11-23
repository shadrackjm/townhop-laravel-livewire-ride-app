<?php

namespace App\Policies;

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
}
