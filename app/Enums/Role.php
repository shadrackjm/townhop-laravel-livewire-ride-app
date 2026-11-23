<?php

namespace App\Enums;

enum Role: string
{
    case Rider = 'rider';
    case Driver = 'driver';

    public function label(): string
    {
        return match ($this) {
            self::Rider => 'Rider',
            self::Driver => 'Driver',
        };
    }
}
