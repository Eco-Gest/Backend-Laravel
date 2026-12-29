<?php

declare(strict_types=1);

namespace App\Services\DTO\Input;

final readonly class RegisterInput
{
    public function __construct(
        public string $email,
        public string $username,
        public string $password,
    ) {}
}
