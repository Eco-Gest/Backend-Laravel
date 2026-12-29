<?php

declare(strict_types=1);

namespace App\Services\DTO\Output;

use Carbon\CarbonImmutable;

/**
 * `category` vaut null quand la catégorie n'est pas renvoyée.
 *
 * DTO : un paramètre de constructeur par champ.
 *
 * @SuppressWarnings("PHPMD.ExcessiveParameterList")
 */
final readonly class TrophyOutput
{
    public function __construct(
        public int $id,
        public int $userId,
        public int $categoryId,
        public ?CarbonImmutable $createdAt,
        public ?CarbonImmutable $updatedAt,
        public ?CategoryOutput $category = null,
    ) {}
}
