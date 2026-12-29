<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Models\UserPointCategory;
use App\Repositories\Contracts\PointRepositoryInterface;
use Override;

final class EloquentPointRepository implements PointRepositoryInterface
{
    #[Override]
    public function find(int $userId, int $categoryId): ?UserPointCategory
    {
        return UserPointCategory::query()->where(['user_id' => $userId, 'category_id' => $categoryId])->first();
    }

    #[Override]
    public function create(int $userId, int $categoryId): UserPointCategory
    {
        return UserPointCategory::query()->create([
            'user_id' => $userId,
            'category_id' => $categoryId,
            'current_point' => 0,
            'total_point' => 0,
        ]);
    }

    #[Override]
    public function save(UserPointCategory $points): void
    {
        $points->save();
    }

    #[Override]
    public function forUser(int $userId): array
    {
        return array_values(UserPointCategory::query()->where('user_id', $userId)->get()->all());
    }

    #[Override]
    public function totalForUser(int $userId): int
    {
        return (int) UserPointCategory::query()->where('user_id', $userId)->sum('total_point');
    }
}
