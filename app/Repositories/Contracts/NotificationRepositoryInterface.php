<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\User;
use Illuminate\Notifications\DatabaseNotification;

interface NotificationRepositoryInterface
{
    /** @return list<DatabaseNotification> de la plus récente à la plus ancienne */
    public function forUser(User $user): array;
}
