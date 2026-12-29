<?php

declare(strict_types=1);

namespace App\Services\DTO\Output;

use Carbon\CarbonImmutable;

/**
 * DTO : un paramètre de constructeur par champ.
 *
 * @SuppressWarnings("PHPMD.ExcessiveParameterList")
 */
final readonly class CategoryPointsOutput
{
    public function __construct(
        public int $id,
        public int $userId,
        public int $categoryId,
        public int $currentPoint,
        public int $totalPoint,
        public ?CarbonImmutable $createdAt,
        public ?CarbonImmutable $updatedAt,
    ) {}
}
