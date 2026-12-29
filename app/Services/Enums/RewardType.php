<?php

declare(strict_types=1);

namespace App\Services\Enums;

enum RewardType: string
{
    case Badge = 'badge';
    case Trophy = 'trophy';
}
