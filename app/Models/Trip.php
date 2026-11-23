<?php

namespace App\Models;

use App\Enums\RideType;
use App\Enums\TripStatus;
use Database\Factories\TripFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Number;

#[Fillable(['rider_id', 'driver_id', 'ride_type', 'status', 'pickup_place_id', 'dropoff_place_id',
    'distance_miles', 'fare_cents', 'rating', 'accepted_at', 'started_at', 'completed_at', 'cancelled_at'])]
class Trip extends Model
{
    /** @use HasFactory<TripFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'ride_type' => RideType::class,
            'status' => TripStatus::class,
            'distance_miles' => 'float',
            'accepted_at' => 'datetime',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    /** @return BelongsTo<User, $this> */
    public function rider(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rider_id');
    }

    /** @return BelongsTo<User, $this> */
    public function driver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    /** @return BelongsTo<Place, $this> */
    public function pickup(): BelongsTo
    {
        return $this->belongsTo(Place::class, 'pickup_place_id');
    }

    /** @return BelongsTo<Place, $this> */
    public function dropoff(): BelongsTo
    {
        return $this->belongsTo(Place::class, 'dropoff_place_id');
    }

    public function fare(): string
    {
        return Number::currency($this->fare_cents / 100, 'USD');
    }
}
