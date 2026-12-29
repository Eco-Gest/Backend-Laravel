<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Models\Reward;
use App\Repositories\Contracts\RewardRepositoryInterface;
use App\Services\Enums\RewardType;
use Override;

final class EloquentRewardRepository implements RewardRepositoryInterface
{
    #[Override]
    public function trophy(): ?Reward
    {
        return Reward::query()->where('type', RewardType::Trophy->value)->first();
    }

    #[Override]
    public function badgeFor(int $totalPoints): ?Reward
    {
        return Reward::query()
            ->where('type', RewardType::Badge->value)
            ->where('point', '<=', $totalPoints)
            ->orderByDesc('point')
            ->first();
    }
}
