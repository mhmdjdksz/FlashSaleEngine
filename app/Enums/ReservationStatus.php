<?php

namespace App\Enums;

enum ReservationStatus: string
{
    case Pending = 'pending';
    case Converted = 'converted';
    case Expired = 'expired';
}
