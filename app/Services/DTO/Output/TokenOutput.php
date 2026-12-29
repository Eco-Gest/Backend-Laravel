<?php

declare(strict_types=1);

namespace App\Services\DTO\Output;

final readonly class TokenOutput
{
    public function __construct(
        public string $accessToken,
        public string $tokenType = 'Bearer',
    ) {}
}
