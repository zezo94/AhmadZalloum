<?php

namespace App\Enums;

enum ProfileStatus: string
{
    case Active     = 'active';
    case NotActive  = 'not_active';
    case Pinned     = 'pinned';
    case Blocked    = 'blocked';
}
