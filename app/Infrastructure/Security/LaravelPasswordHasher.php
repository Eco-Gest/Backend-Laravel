<?php

declare(strict_types=1);

namespace App\Infrastructure\Security;

use App\Services\Contracts\Gateways\PasswordHasherInterface;
use Illuminate\Contracts\Hashing\Hasher;
use Override;

final class LaravelPasswordHasher implements PasswordHasherInterface
{
    public function __construct(
        private readonly Hasher $hasher,
    ) {}

    #[Override]
    public function hash(string $plainPassword): string
    {
        return $this->hasher->make($plainPassword);
    }

    #[Override]
    public function check(string $plainPassword, string $hashedPassword): bool
    {
        return $this->hasher->check($plainPassword, $hashedPassword);
    }
}
