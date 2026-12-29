<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\Post;

interface PostRepositoryInterface
{
    public function findById(int $id): ?Post;

    /** Publication avec ses relations d'affichage (catégorie, tags, likes, commentaires, auteur, participants). */
    public function findWithDetails(int $id): ?Post;

    /** @param array<string, mixed> $attributes */
    public function create(array $attributes): Post;

    /** @param array<string, mixed> $attributes */
    public function update(Post $post, array $attributes): Post;

    public function delete(Post $post): void;

    /** @return list<Post> publications de la page, de la plus récente à la plus ancienne, avec leurs relations d'affichage */
    public function latestWithDetails(int $page, int $perPage): array;

    /** @return list<Post> publications dont le titre ou la description contient le texte (relations de la recherche chargées) */
    public function searchByText(string $query, int $limit): array;

    public function countParticipations(int $postId): int;

    public function deleteActionsOfAuthor(int $authorId): void;

}
