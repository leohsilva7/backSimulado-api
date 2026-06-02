<?php

declare(strict_types=1);

namespace App\Enums;

enum ContactType: string
{
    case DIRECTOR = 'director';
    case ADMINISTRATIVE = 'administrative';
}
