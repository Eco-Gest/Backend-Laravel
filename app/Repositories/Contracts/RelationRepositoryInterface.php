<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\UsersRelation;

interface RelationRepositoryInterface
{
    public function findById(int $id): ?UsersRelation;

    /** @param list<string> $statuses aucun filtre si vide */
    public function find(int $followerId, int $followingId, array $statuses = []): ?UsersRelation;

    /** @param list<string> $statuses */
    public function exists(int $followerId, int $followingId, array $statuses): bool;

    public function create(int $followerId, int $followingId, string $status): UsersRelation;

    public function save(UsersRelation $relation): void;

    public function delete(UsersRelation $relation): void;

    /** Supprime toutes les relations correspondantes. */
    public function deleteMatching(int $followerId, int $followingId, string $status): void;
}
