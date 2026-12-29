<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\Contracts\LikeRepositoryInterface;
use App\Repositories\Contracts\PostRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Services\Contracts\Gateways\NotifierInterface;
use App\Services\Contracts\LikeServiceInterface;
use App\Services\DTO\Output\LikeOutput;
use App\Services\Exceptions\BusinessRuleException;
use App\Services\Exceptions\NotFoundException;
use App\Services\Mappers\PostMapper;
use Override;

final class LikeService implements LikeServiceInterface
{
    private const POST_NOT_FOUND = 'Post not found.';

    public function __construct(
        private readonly LikeRepositoryInterface $likes,
        private readonly PostRepositoryInterface $posts,
        private readonly UserRepositoryInterface $users,
        private readonly NotifierInterface $notifier,
        private readonly PostMapper $mapper,
    ) {}

    #[Override]
    public function like(int $actorId, int $postId): LikeOutput
    {
        $post = $this->posts->findById($postId) ?? throw new NotFoundException(self::POST_NOT_FOUND);
        if ($this->likes->exists($postId, $actorId)) {
            throw new BusinessRuleException('Post already liked.');
        }

        $like = $this->likes->create($postId, $actorId);
        $author = $post->author_id === null ? null : $this->users->findById($post->author_id);
        $fan = $this->users->findById($actorId);
        if ($author !== null && $fan !== null && $author->id !== $actorId) {
            $this->notifier->postLiked($author, $fan, $post, $like);
        }

        return $this->mapper->toLikeOutput($like);
    }

    #[Override]
    public function unlike(int $actorId, int $postId): void
    {
        if ($this->posts->findById($postId) === null) {
            throw new NotFoundException(self::POST_NOT_FOUND);
        }
        if (! $this->likes->exists($postId, $actorId)) {
            throw new BusinessRuleException('Post not liked.');
        }

        $this->likes->deleteFor($postId, $actorId);
    }
}
