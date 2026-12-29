<?php

declare(strict_types=1);

namespace App\Services\Enums;

enum PostType: string
{
    case Action = 'action';
    case Challenge = 'challenge';
}
