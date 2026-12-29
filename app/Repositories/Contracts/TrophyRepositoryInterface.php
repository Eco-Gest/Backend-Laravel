<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\UserTrophy;

interface TrophyRepositoryInterface
{
    public function create(int $userId, int $categoryId): UserTrophy;

    /** @return list<UserTrophy> trophées avec leur catégorie */
    public function forUserWithCategory(int $userId): array;

    public function findForCategory(int $userId, int $categoryId): ?UserTrophy;
}
