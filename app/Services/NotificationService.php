<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\Contracts\CommentRepositoryInterface;
use App\Repositories\Contracts\LikeRepositoryInterface;
use App\Repositories\Contracts\NotificationRepositoryInterface;
use App\Repositories\Contracts\PostRepositoryInterface;
use App\Repositories\Contracts\RelationRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Services\Contracts\NotificationServiceInterface;
use App\Services\DTO\Output\NotificationOutput;
use App\Services\DTO\Output\NotificationRecordOutput;
use App\Services\Enums\RelationStatus;
use App\Services\Exceptions\NotFoundException;
use App\Services\Mappers\CommunityMapper;
use App\Services\Mappers\PostMapper;
use App\Services\Mappers\UserMapper;
use Illuminate\Notifications\DatabaseNotification;
use Override;

/**
 * Notifications reçues, avec l'objet concerné (like, commentaire, demande d'abonnement) et un titre
 * prêt à afficher. Une notification dont l'objet a été supprimé est renvoyée vide.
 *
 * Agrège trois types de notifications et leurs objets.
 *
 * Le constructeur reçoit une dépendance par paramètre (10 au plus, conventions §6).
 *
 * @SuppressWarnings("PHPMD.CouplingBetweenObjects")
 * @SuppressWarnings("PHPMD.ExcessiveParameterList")
 */
final class NotificationService implements NotificationServiceInterface
{
    public function __construct(
        private readonly NotificationRepositoryInterface $notifications,
        private readonly UserRepositoryInterface $users,
        private readonly PostRepositoryInterface $posts,
        private readonly LikeRepositoryInterface $likes,
        private readonly CommentRepositoryInterface $comments,
        private readonly RelationRepositoryInterface $relations,
        private readonly UserMapper $userMapper,
        private readonly PostMapper $postMapper,
        private readonly CommunityMapper $communityMapper,
    ) {}

    #[Override]
    public function forUser(int $userId): array
    {
        $user = $this->users->findById($userId) ?? throw new NotFoundException();

        return array_map($this->toOutput(...), $this->notifications->forUser($user));
    }

    private function toOutput(DatabaseNotification $notification): NotificationOutput
    {
        /** @var array<string, mixed> $data */
        $data = $notification->data;

        return match (true) {
            isset($data['like_id']) => $this->likeNotification($notification, (int) $data['like_id']),
            isset($data['comment_id']) => $this->commentNotification($notification, (int) $data['comment_id']),
            isset($data['subscription_id']) => $this->subscriptionNotification($notification, (int) $data['subscription_id']),
            default => new NotificationOutput(),
        };
    }

    private function likeNotification(DatabaseNotification $notification, int $likeId): NotificationOutput
    {
        $like = $this->likes->findById($likeId);
        $fan = $like === null ? null : $this->users->findById($like->user_id);
        if ($like === null || $fan === null) {
            return new NotificationOutput();
        }

        $post = $this->posts->findById($like->post_id);

        return new NotificationOutput(
            user: $this->userMapper->toOutput($fan),
            post: $post === null ? null : $this->postMapper->toOutput($post),
            title: $post === null ? null : $fan->username . ' a liké votre publication !',
            notification: $post === null ? null : $this->toRecordOutput($notification),
        );
    }

    private function commentNotification(DatabaseNotification $notification, int $commentId): NotificationOutput
    {
        $comment = $this->comments->findById($commentId);
        if ($comment === null) {
            return new NotificationOutput();
        }

        $author = $comment->author_id === null ? null : $this->users->findById($comment->author_id);
        $post = $author === null ? null : $this->posts->findById($comment->post_id);

        return new NotificationOutput(
            user: $author === null ? null : $this->userMapper->toOutput($author),
            post: $post === null ? null : $this->postMapper->toOutput($post),
            comment: $this->postMapper->toCommentOutput($comment),
            title: $author === null || $post === null ? null : $author->username . ' a commenté votre publication !',
            notification: $post === null ? null : $this->toRecordOutput($notification),
        );
    }

    private function subscriptionNotification(DatabaseNotification $notification, int $relationId): NotificationOutput
    {
        $relation = $this->relations->findById($relationId);
        if ($relation === null) {
            return new NotificationOutput();
        }

        // L'utilisateur suivi voit son abonné ; l'abonné voit celui qui a accepté sa demande
        $isFollowed = (int) $notification->notifiable_id === $relation->following_id;
        $other = $this->users->findById($isFollowed ? $relation->follower_id : $relation->following_id);
        $username = $other === null ? '' : $other->username;

        return new NotificationOutput(
            user: $other === null ? null : $this->userMapper->toOutput($other),
            subscription: $this->communityMapper->toRelationOutput($relation),
            title: match ($relation->status) {
                RelationStatus::Pending->value => $username . ' a demandé à vous suivre !',
                RelationStatus::Approved->value => $username
                    . ($isFollowed ? ' vous suit maintenant !' : " a accepté votre demande d'invitation !"),
                default => null,
            },
            notification: $this->toRecordOutput($notification),
        );
    }

    private function toRecordOutput(DatabaseNotification $notification): NotificationRecordOutput
    {
        /** @var array<string, mixed> $data */
        $data = $notification->data;

        return new NotificationRecordOutput(
            id: (string) $notification->id,
            type: (string) $notification->type,
            notifiableType: (string) $notification->notifiable_type,
            notifiableId: (int) $notification->notifiable_id,
            data: $data,
            readAt: $notification->read_at?->toImmutable(),
            createdAt: $notification->created_at?->toImmutable(),
            updatedAt: $notification->updated_at?->toImmutable(),
        );
    }
}
