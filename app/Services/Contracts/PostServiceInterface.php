<?php

declare(strict_types=1);

namespace App\Services\Contracts;

use App\Models\Post;
use App\Services\DTO\Input\CreatePostInput;
use App\Services\DTO\Input\UpdatePostInput;
use App\Services\DTO\Output\PostDetailsOutput;
use App\Services\DTO\Output\PostOutput;
use App\Services\Exceptions\BusinessRuleException;
use App\Services\Exceptions\ConflictException;
use App\Services\Exceptions\ForbiddenException;
use App\Services\Exceptions\NotFoundException;

interface PostServiceInterface
{
    /** @return list<PostDetailsOutput> publications visibles de la page */
    public function feed(int $viewerId, int $page): array;

    /** @throws NotFoundException|BusinessRuleException */
    public function create(CreatePostInput $input): PostOutput;

    /** @throws NotFoundException|ForbiddenException */
    public function show(int $viewerId, int $postId): PostDetailsOutput;

    /** @throws NotFoundException|ForbiddenException|ConflictException|BusinessRuleException */
    public function update(UpdatePostInput $input): PostOutput;

    /** @throws NotFoundException|ForbiddenException */
    public function delete(int $actorId, int $postId): void;

    /** @return list<PostDetailsOutput>|null publications visibles portant ce tag, null si le tag n'existe pas */
    public function getPostsByTag(string $label, ?int $viewerId = null): ?array;

    /** L'auteur devient participant de sa publication et reçoit une ligne de points à zéro dans la catégorie. */
    public function addAuthorPostToUserPostParticipation(Post $post): void;
}
