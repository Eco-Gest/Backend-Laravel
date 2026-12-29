<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\User;

interface UserRepositoryInterface
{
    public function findById(int $id): ?User;

    public function findByEmail(string $email): ?User;

    /** Utilisateur avec son badge, ses trophées, participations, abonnés et abonnements. */
    public function findProfile(int $id): ?User;

    /** @param array<string, mixed> $attributes */
    public function create(array $attributes): User;

    /** @param array<string, mixed> $attributes */
    public function update(User $user, array $attributes): User;

    public function delete(User $user): void;

    /** @return list<User> utilisateurs avec leur badge */
    public function searchByUsernameOrEmail(string $query, int $limit): array;

    public function createAccessToken(User $user, string $name): string;
}
