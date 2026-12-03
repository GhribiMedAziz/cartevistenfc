<?php

namespace App\Enums;

enum CardStatus: string
{
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case LOST = 'lost';

    public function label(): string
    {
        return match ($this) {
            self::ACTIVE => 'Active',
            self::INACTIVE => 'Inactive',
            self::LOST => 'Perdue',
        };
    }
}
