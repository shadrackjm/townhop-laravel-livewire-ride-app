<?php

namespace App\Events;

use App\Models\Trip;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;

// The driver's car moved: only the new position, a few bytes, many times a minute
class DriverMoved implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets;

    public function __construct(public int $tripId, public float $lat, public float $lng) {}

    public function broadcastOn(): array
    {
        return [new PrivateChannel("trips.{$this->tripId}")];
    }
}
