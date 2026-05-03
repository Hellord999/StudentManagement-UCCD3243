<?php

namespace App\Enums;

enum EventType: string
{
    case University  = 'University Event';
    case Competition = 'Competition';
    case Workshop    = 'Workshop';
    case Talk        = 'Talk';
    case Conference  = 'Conference';
    case Seminar     = 'Seminar';
    case Other       = 'Other';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
