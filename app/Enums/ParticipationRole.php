<?php

namespace App\Enums;

enum ParticipationRole: string
{
    case Participant  = 'Participant';
    case Volunteer    = 'Volunteer';
    case Committee    = 'Committee';
    case Speaker      = 'Speaker';
    case Facilitator  = 'Facilitator';
    case Other        = 'Other';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
