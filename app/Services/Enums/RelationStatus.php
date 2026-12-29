<?php

declare(strict_types=1);

namespace App\Services\Enums;

enum RelationStatus: string
{
    case Pending = 'pending';
    case Approved = 'approved';
    case Blocked = 'blocked';
}
