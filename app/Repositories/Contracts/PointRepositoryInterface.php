<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\UserPointCategory;

interface PointRepositoryInterface
{
    public function find(int $userId, int $categoryId): ?UserPointCategory;

    public function create(int $userId, int $categoryId): UserPointCategory;

    public function save(UserPointCategory $points): void;

    /** @return list<UserPointCategory> */
    public function forUser(int $userId): array;

    public function totalForUser(int $userId): int;
}
