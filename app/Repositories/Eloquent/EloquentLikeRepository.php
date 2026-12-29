<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Models\Like;
use App\Repositories\Contracts\LikeRepositoryInterface;
use Override;

final class EloquentLikeRepository implements LikeRepositoryInterface
{
    #[Override]
    public function findById(int $id): ?Like
    {
        return Like::query()->find($id);
    }

    #[Override]
    public function exists(int $postId, int $userId): bool
    {
        return Like::query()->where(['post_id' => $postId, 'user_id' => $userId])->exists();
    }

    #[Override]
    public function create(int $postId, int $userId): Like
    {
        return Like::query()->create(['post_id' => $postId, 'user_id' => $userId]);
    }

    #[Override]
    public function deleteFor(int $postId, int $userId): void
    {
        Like::query()->where(['post_id' => $postId, 'user_id' => $userId])->delete();
    }
}
