<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Override;

final class EloquentUserRepository implements UserRepositoryInterface
{
    private const PROFILE_RELATIONS = ['badge', 'userTrophy', 'userPostParticipation', 'follower.follower', 'following.following'];

    #[Override]
    public function findById(int $id): ?User
    {
        return User::query()->find($id);
    }

    #[Override]
    public function findByEmail(string $email): ?User
    {
        return User::query()->where('email', $email)->first();
    }

    #[Override]
    public function findProfile(int $id): ?User
    {
        return User::query()->with(self::PROFILE_RELATIONS)->find($id);
    }

    #[Override]
    public function create(array $attributes): User
    {
        return User::query()->create($attributes);
    }

    #[Override]
    public function update(User $user, array $attributes): User
    {
        $user->update($attributes);

        return $user;
    }

    #[Override]
    public function delete(User $user): void
    {
        $user->delete();
    }

    #[Override]
    public function searchByUsernameOrEmail(string $query, int $limit): array
    {
        return array_values(
            User::query()
                ->with('badge')
                ->where('username', 'ILIKE', '%' . $query . '%')
                ->orWhere('email', 'ILIKE', '%' . $query . '%')
                ->take($limit)
                ->get()
                ->all(),
        );
    }

    #[Override]
    public function createAccessToken(User $user, string $name): string
    {
        return $user->createToken($name)->plainTextToken;
    }
}
