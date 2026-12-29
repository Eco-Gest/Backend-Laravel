<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\Contracts\CommentRepositoryInterface;
use App\Repositories\Contracts\ParticipationRepositoryInterface;
use App\Repositories\Contracts\PostRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Services\Contracts\AccessPolicyInterface;
use App\Services\Contracts\CommentServiceInterface;
use App\Services\Contracts\Gateways\NotifierInterface;
use App\Services\DTO\Output\CommentOutput;
use App\Services\Exceptions\NotFoundException;
use App\Services\Mappers\PostMapper;
use Override;

/**
 * Le constructeur reçoit une dépendance par paramètre (10 au plus, conventions §6).
 *
 * @SuppressWarnings("PHPMD.ExcessiveParameterList")
 */
final class CommentService implements CommentServiceInterface
{
    public function __construct(
        private readonly CommentRepositoryInterface $comments,
        private readonly PostRepositoryInterface $posts,
        private readonly ParticipationRepositoryInterface $participations,
        private readonly UserRepositoryInterface $users,
        private readonly AccessPolicyInterface $access,
        private readonly NotifierInterface $notifier,
        private readonly PostMapper $mapper,
    ) {}

    #[Override]
    public function comment(int $actorId, int $postId, string $content): CommentOutput
    {
        $post = $this->posts->findById($postId) ?? throw new NotFoundException();
        $author = $this->users->findById($actorId) ?? throw new NotFoundException();
        $comment = $this->comments->create($postId, $actorId, $content);

        foreach ($this->participations->forPostWithUsers($postId) as $participation) {
            $participant = $participation->users;
            if ($participant !== null && $participant->id !== $actorId) {
                $this->notifier->postCommented($participant, $author, $post, $comment);
            }
        }

        return $this->mapper->toCommentOutput($comment);
    }

    #[Override]
    public function update(int $actorId, int $commentId, string $content): CommentOutput
    {
        $comment = $this->comments->findById($commentId) ?? throw new NotFoundException();
        $this->access->ensureIsOwner($actorId, $comment->author_id);

        return $this->mapper->toCommentOutput($this->comments->updateContent($comment, $content));
    }

    #[Override]
    public function delete(int $actorId, int $commentId): void
    {
        $comment = $this->comments->findById($commentId) ?? throw new NotFoundException();
        $this->access->ensureIsOwner($actorId, $comment->author_id);

        $this->comments->delete($comment);
    }
}
