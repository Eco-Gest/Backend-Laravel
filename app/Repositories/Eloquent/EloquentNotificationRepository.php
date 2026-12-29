<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Models\User;
use App\Repositories\Contracts\NotificationRepositoryInterface;
use Override;

final class EloquentNotificationRepository implements NotificationRepositoryInterface
{
    #[Override]
    public function forUser(User $user): array
    {
        return array_values($user->notifications()->get()->all());
    }
}
