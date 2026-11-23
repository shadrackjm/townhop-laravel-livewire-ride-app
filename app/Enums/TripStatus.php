<?php

namespace App\Enums;

enum TripStatus: string
{
    case Requested = 'requested';
    case Accepted = 'accepted';
    case InProgress = 'in_progress';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Requested => 'Looking for a driver',
            self::Accepted => 'Driver on the way',
            self::InProgress => 'On the trip',
            self::Completed => 'Completed',
            self::Cancelled => 'Cancelled',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Requested => 'amber',
            self::Accepted => 'sky',
            self::InProgress => 'emerald',
            self::Completed => 'zinc',
            self::Cancelled => 'red',
        };
    }

    // a trip that is still going on: the rider cannot book another one
    public function isActive(): bool
    {
        return in_array($this, [self::Requested, self::Accepted, self::InProgress]);
    }

    // the rules of a trip's life in one place: which status may come next
    public function canBecome(self $next): bool
    {
        return in_array($next, match ($this) {
            self::Requested => [self::Accepted, self::Cancelled],
            self::Accepted => [self::InProgress, self::Cancelled],
            self::InProgress => [self::Completed],
            self::Completed, self::Cancelled => [],
        });
    }

    /** @return list<self> */
    public static function active(): array
    {
        return [self::Requested, self::Accepted, self::InProgress];
    }
}
