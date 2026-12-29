<?php

declare(strict_types=1);

namespace App\Services\DTO\Output;

use Carbon\CarbonImmutable;

/**
 * DTO : un paramètre de constructeur par champ.
 *
 * @SuppressWarnings("PHPMD.ExcessiveParameterList")
 */
final readonly class CategoryOutput
{
    public function __construct(
        public int $id,
        public ?string $title,
        public ?string $image,
        public ?CarbonImmutable $createdAt,
        public ?CarbonImmutable $updatedAt,
    ) {}
}
