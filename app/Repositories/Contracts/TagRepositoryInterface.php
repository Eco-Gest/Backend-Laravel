<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\Post;
use App\Models\Tag;

interface TagRepositoryInterface
{
    /** @return list<Tag> */
    public function all(): array;

    public function findByLabel(string $label): ?Tag;

    public function create(string $label): Tag;

    /** @return list<Post> publications portant ce tag, avec leurs relations d'affichage */
    public function postsWithDetails(Tag $tag): array;

    /** @return list<Post> publications des tags dont le libellé contient le texte */
    public function postsOfMatchingTags(string $query, int $limit): array;

    /** @return list<int> identifiants des tags de la publication */
    public function idsOfPost(Post $post): array;

    /** @param list<int> $tagIds */
    public function attachToPost(Post $post, array $tagIds): void;

    /** @param list<int> $tagIds */
    public function detachFromPost(Post $post, array $tagIds): void;
}
