<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use Carbon\CarbonImmutable;

/** Jetons de réinitialisation de mot de passe : un seul par e-mail, stocké haché. */
interface PasswordResetRepositoryInterface
{
    public function replace(string $email, string $tokenHash, CarbonImmutable $createdAt): void;

    /** @return array{token: string, created_at: string|null}|null */
    public function find(string $email): ?array;

    public function delete(string $email): void;
}
