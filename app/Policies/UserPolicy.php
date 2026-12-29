<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\User;
use App\Services\Contracts\AccessPolicyInterface;

/** Adaptateur Gate de Laravel : les règles sont portées par AccessPolicyInterface. */
final class UserPolicy
{
    public function __construct(
        private readonly AccessPolicyInterface $access,
    ) {}

    public function view(User $viewer, User $user): bool
    {
        return $this->access->canView($viewer->id, $user->id);
    }

    public function update(User $viewer, User $user): bool
    {
        return $viewer->id === $user->id;
    }

    public function delete(User $viewer, User $user): bool
    {
        return $viewer->id === $user->id;
    }
}
