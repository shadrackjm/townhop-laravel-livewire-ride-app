<?php

namespace App\Events;

use App\Models\Trip;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

// A driver took a ride: the rider sees it at once, and the ride leaves the other drivers' lists
class TripAccepted implements ShouldBroadcastNow, ShouldDispatchAfterCommit
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Trip $trip) {}

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel("trips.{$this->trip->id}"),
            new PrivateChannel('drivers'),
        ];
    }

    public function broadcastWith(): array
    {
        return ['trip_id' => $this->trip->id];
    }
}
