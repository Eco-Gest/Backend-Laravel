<?php

declare(strict_types=1);

namespace App\Services\Contracts;

use App\Services\DTO\Output\CategoryPointsOutput;
use App\Services\Exceptions\BusinessRuleException;
use App\Services\Exceptions\NotFoundException;

/** Lecture des points par catégorie ; ils ne sont modifiés que par le calcul des points (écart E-08). */
interface CategoryPointsServiceInterface
{
    /**
     * @return list<CategoryPointsOutput>
     *
     * @throws NotFoundException|BusinessRuleException
     */
    public function pointsOf(int $viewerId, int $userId): array;

    /** @throws NotFoundException|BusinessRuleException */
    public function pointsInCategory(int $viewerId, int $userId, int $categoryId): CategoryPointsOutput;
}
