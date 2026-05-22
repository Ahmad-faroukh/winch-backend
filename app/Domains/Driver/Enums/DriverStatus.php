<?php

namespace App\Domains\Driver\Enums;

enum DriverStatus: string
{
    case AVAILABLE = 'available';
    case IN_TRIP = 'in_trip';
    case OFFLINE = 'offline';

    public function label(): string
    {
        return match ($this) {
            self::AVAILABLE => 'Available',
            self::IN_TRIP => 'In Trip',
            self::OFFLINE => 'Offline',
        };
    }
}