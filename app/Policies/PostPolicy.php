<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Post;
use App\Models\User;
use App\Services\Contracts\AccessPolicyInterface;

/** Adaptateur Gate de Laravel : les règles sont portées par AccessPolicyInterface. */
final class PostPolicy
{
    public function __construct(
        private readonly AccessPolicyInterface $access,
    ) {}

    public function view(User $user, Post $post): bool
    {
        return $this->access->canView($user->id, $post->author_id);
    }

    /** Tout utilisateur connecté peut publier. */
    public function create(): bool
    {
        return true;
    }

    public function update(User $user, Post $post): bool
    {
        return $user->id === $post->author_id;
    }

    public function delete(User $user, Post $post): bool
    {
        return $user->id === $post->author_id;
    }
}
