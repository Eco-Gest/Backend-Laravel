<?php

declare(strict_types=1);

namespace App\Services\DTO\Input;

final readonly class ChangePasswordInput
{
    public function __construct(
        public int $actorId,
        public string $oldPassword,
        public string $newPassword,
    ) {}
}
