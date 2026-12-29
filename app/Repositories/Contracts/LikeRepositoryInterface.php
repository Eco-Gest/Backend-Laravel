<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\Like;

interface LikeRepositoryInterface
{
    public function findById(int $id): ?Like;

    public function exists(int $postId, int $userId): bool;

    public function create(int $postId, int $userId): Like;

    public function deleteFor(int $postId, int $userId): void;
}
