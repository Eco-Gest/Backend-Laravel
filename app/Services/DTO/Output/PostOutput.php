<?php

declare(strict_types=1);

namespace App\Services\DTO\Output;

use Carbon\CarbonImmutable;

/**
 * DTO : un paramètre de constructeur par champ.
 *
 * @SuppressWarnings("PHPMD.ExcessiveParameterList")
 */
final readonly class PostOutput
{
    public function __construct(
        public int $id,
        public int $categoryId,
        public ?int $authorId,
        public ?string $title,
        public ?string $description,
        public ?string $image,
        public ?string $position,
        public string $type,
        public string $level,
        public ?string $startDate,
        public ?string $endDate,
        public ?CarbonImmutable $createdAt,
        public ?CarbonImmutable $updatedAt,
    ) {}
}
