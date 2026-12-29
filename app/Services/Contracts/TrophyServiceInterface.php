<?php

declare(strict_types=1);

namespace App\Services\Contracts;

use App\Services\DTO\Output\TrophyOutput;
use App\Services\Exceptions\BusinessRuleException;
use App\Services\Exceptions\NotFoundException;

interface TrophyServiceInterface
{
    /**
     * @return list<TrophyOutput>
     *
     * @throws NotFoundException|BusinessRuleException
     */
    public function trophiesOf(int $viewerId, int $userId): array;

    /** @throws NotFoundException|BusinessRuleException */
    public function trophyInCategory(int $viewerId, int $userId, int $categoryId): TrophyOutput;
}
