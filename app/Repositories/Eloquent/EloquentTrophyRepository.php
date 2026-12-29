<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Models\UserTrophy;
use App\Repositories\Contracts\TrophyRepositoryInterface;
use Override;

final class EloquentTrophyRepository implements TrophyRepositoryInterface
{
    #[Override]
    public function create(int $userId, int $categoryId): UserTrophy
    {
        return UserTrophy::query()->create(['user_id' => $userId, 'category_id' => $categoryId]);
    }

    #[Override]
    public function forUserWithCategory(int $userId): array
    {
        return array_values(UserTrophy::query()->with('categories')->where('user_id', $userId)->get()->all());
    }

    #[Override]
    public function findForCategory(int $userId, int $categoryId): ?UserTrophy
    {
        return UserTrophy::query()
            ->with('categories')
            ->where(['user_id' => $userId, 'category_id' => $categoryId])
            ->first();
    }
}
