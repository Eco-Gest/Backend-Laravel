<?php

declare(strict_types=1);

namespace App\Services\Contracts;

use App\Services\DTO\Output\NotificationOutput;
use App\Services\Exceptions\NotFoundException;

interface NotificationServiceInterface
{
    /**
     * @return list<NotificationOutput>
     *
     * @throws NotFoundException
     */
    public function forUser(int $userId): array;
}
