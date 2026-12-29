<?php

declare(strict_types=1);

namespace App\Services\DTO\Output;

use Carbon\CarbonImmutable;

final readonly class TagOutput
{
    public function __construct(
        public int $id,
        public ?string $label,
        public ?CarbonImmutable $createdAt,
        public ?CarbonImmutable $updatedAt,
    ) {}
}
