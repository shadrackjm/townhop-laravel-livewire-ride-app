<?php

use App\Models\Trip;
use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (string) $user->id === (string) $id;
});

// a private channel per trip: only the people who may see the trip may listen
Broadcast::channel('trips.{trip}', fn (User $user, Trip $trip) => $user->can('view', $trip));

// new ride requests go to drivers only
Broadcast::channel('drivers', fn (User $user) => $user->isDriver());
