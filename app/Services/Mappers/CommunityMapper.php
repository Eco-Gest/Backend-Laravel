<?php

declare(strict_types=1);

namespace App\Services\Mappers;

use App\Models\UserPointCategory;
use App\Models\UsersRelation;
use App\Models\UserTrophy;
use App\Services\DTO\Output\CategoryPointsOutput;
use App\Services\DTO\Output\RelationOutput;
use App\Services\DTO\Output\TrophyOutput;

/** DAO → DTO de sortie des points, trophées et relations entre utilisateurs. */
final class CommunityMapper
{
    public function __construct(
        private readonly UserMapper $users,
        private readonly CatalogMapper $catalog,
    ) {}

    public function toPointsOutput(UserPointCategory $points): CategoryPointsOutput
    {
        return new CategoryPointsOutput(
            id: $points->id,
            userId: (int) $points->user_id,
            categoryId: (int) $points->category_id,
            currentPoint: (int) $points->current_point,
            totalPoint: (int) $points->total_point,
            createdAt: $points->created_at?->toImmutable(),
            updatedAt: $points->updated_at?->toImmutable(),
        );
    }

    public function toTrophyOutput(UserTrophy $trophy): TrophyOutput
    {
        $category = $trophy->relationLoaded('categories') ? $trophy->categories : null;

        return new TrophyOutput(
            id: $trophy->id,
            userId: (int) $trophy->user_id,
            categoryId: (int) $trophy->category_id,
            createdAt: $trophy->created_at?->toImmutable(),
            updatedAt: $trophy->updated_at?->toImmutable(),
            category: $category === null ? null : $this->catalog->toCategoryOutput($category),
        );
    }

    public function toRelationOutput(UsersRelation $relation): RelationOutput
    {
        $follower = $relation->relationLoaded('follower') ? $relation->follower : null;
        $following = $relation->relationLoaded('following') ? $relation->following : null;

        return new RelationOutput(
            id: $relation->id,
            followerId: (int) $relation->follower_id,
            followingId: (int) $relation->following_id,
            status: $relation->status,
            createdAt: $relation->created_at?->toImmutable(),
            updatedAt: $relation->updated_at?->toImmutable(),
            follower: $follower === null ? null : $this->users->toOutput($follower),
            following: $following === null ? null : $this->users->toOutput($following),
        );
    }
}
