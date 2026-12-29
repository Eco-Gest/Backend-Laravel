<?php

declare(strict_types=1);

namespace App\Services\Mappers;

use App\Models\Reward;
use App\Models\User;
use App\Services\DTO\Output\RewardOutput;
use App\Services\DTO\Output\UserOutput;

/** DAO → DTO de sortie. Une relation n'est reprise que si elle a été chargée par le repository. */
final class UserMapper
{
    public function toOutput(User $user): UserOutput
    {
        $badge = $user->relationLoaded('badge') ? $user->badge : null;

        return new UserOutput(
            id: $user->id,
            username: $user->username,
            email: $user->email,
            image: $user->image,
            birthdate: $user->birthdate,
            biography: $user->biography,
            position: $user->position,
            isPrivate: (bool) $user->is_private,
            badgeId: (int) $user->badge_id,
            createdAt: $user->created_at?->toImmutable(),
            updatedAt: $user->updated_at?->toImmutable(),
            badge: $badge === null ? null : $this->toRewardOutput($badge),
        );
    }

    public function toRewardOutput(Reward $reward): RewardOutput
    {
        return new RewardOutput(
            id: $reward->id,
            title: $reward->title,
            image: $reward->image,
            type: $reward->type,
            point: (int) $reward->point,
            createdAt: $reward->created_at?->toImmutable(),
            updatedAt: $reward->updated_at?->toImmutable(),
        );
    }
}
