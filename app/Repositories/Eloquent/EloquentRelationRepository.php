<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Models\UsersRelation;
use App\Repositories\Contracts\RelationRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Override;

final class EloquentRelationRepository implements RelationRepositoryInterface
{
    #[Override]
    public function findById(int $id): ?UsersRelation
    {
        return UsersRelation::query()->find($id);
    }

    #[Override]
    public function find(int $followerId, int $followingId, array $statuses = []): ?UsersRelation
    {
        return $this->between($followerId, $followingId, $statuses)->first();
    }

    #[Override]
    public function exists(int $followerId, int $followingId, array $statuses): bool
    {
        return $this->between($followerId, $followingId, $statuses)->exists();
    }

    #[Override]
    public function create(int $followerId, int $followingId, string $status): UsersRelation
    {
        return UsersRelation::query()->create([
            'follower_id' => $followerId,
            'following_id' => $followingId,
            'status' => $status,
        ]);
    }

    #[Override]
    public function save(UsersRelation $relation): void
    {
        $relation->save();
    }

    #[Override]
    public function delete(UsersRelation $relation): void
    {
        $relation->delete();
    }

    #[Override]
    public function deleteMatching(int $followerId, int $followingId, string $status): void
    {
        $this->between($followerId, $followingId, [$status])->delete();
    }

    /**
     * @param list<string> $statuses
     * @return Builder<UsersRelation>
     */
    private function between(int $followerId, int $followingId, array $statuses): Builder
    {
        $query = UsersRelation::query()->where(['follower_id' => $followerId, 'following_id' => $followingId]);

        return $statuses === [] ? $query : $query->whereIn('status', $statuses);
    }
}
