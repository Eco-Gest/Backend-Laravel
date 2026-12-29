<?php

declare(strict_types=1);

namespace App\Services\DTO\Output;

use Carbon\CarbonImmutable;

/**
 * DTO : un paramètre de constructeur par champ.
 *
 * @SuppressWarnings("PHPMD.ExcessiveParameterList")
 */
final readonly class UserOutput
{
    public function __construct(
        public int $id,
        public string $username,
        public string $email,
        public ?string $image,
        public ?string $birthdate,
        public ?string $biography,
        public ?string $position,
        public bool $isPrivate,
        public int $badgeId,
        public ?CarbonImmutable $createdAt,
        public ?CarbonImmutable $updatedAt,
        public ?RewardOutput $badge = null,
    ) {}
}
