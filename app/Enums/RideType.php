<?php

namespace App\Enums;

enum RideType: string
{
    case Standard = 'standard';
    case Xl = 'xl';

    public function label(): string
    {
        return match ($this) {
            self::Standard => 'Standard',
            self::Xl => 'XL',
        };
    }

    public function seats(): int
    {
        return match ($this) {
            self::Standard => 4,
            self::Xl => 6,
        };
    }

    // prices in cents, so we never round money with floats
    public function baseFareCents(): int
    {
        return match ($this) {
            self::Standard => 250,
            self::Xl => 400,
        };
    }

    public function perMileCents(): int
    {
        return match ($this) {
            self::Standard => 175,
            self::Xl => 260,
        };
    }
}
