<?php

namespace App\Actions;

use App\Enums\TripStatus;
use App\Events\TripStatusChanged;
use App\Models\Trip;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

// Start, complete or cancel a trip: always through this class, so the rules are always checked
class UpdateTripStatus
{
    public function handle(Trip $trip, TripStatus $next): Trip
    {
        return DB::transaction(function () use ($trip, $next) {
            $trip = Trip::whereKey($trip->id)->lockForUpdate()->firstOrFail();

            if (! $trip->status->canBecome($next)) {
                throw ValidationException::withMessages([
                    'trip' => "A trip that is {$trip->status->label()} cannot become {$next->label()}.",
                ]);
            }

            $trip->update(['status' => $next] + match ($next) {
                TripStatus::InProgress => ['started_at' => now()],
                TripStatus::Completed => ['completed_at' => now()],
                TripStatus::Cancelled => ['cancelled_at' => now()],
                default => [],
            });

            TripStatusChanged::dispatch($trip);

            return $trip;
        });
    }
}
