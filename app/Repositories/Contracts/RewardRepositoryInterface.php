<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\Reward;

interface RewardRepositoryInterface
{
    public function trophy(): ?Reward;

    /** Badge le plus élevé atteint avec ce total de points. */
    public function badgeFor(int $totalPoints): ?Reward;
}
