<?php

declare(strict_types=1);

namespace App\Infrastructure\Notifications;

use App\Models\Comment;
use App\Models\Like;
use App\Models\Post;
use App\Models\User;
use App\Models\UsersRelation;
use App\Notifications\PostCommented;
use App\Notifications\PostLiked;
use App\Notifications\UserSubscribed;
use App\Services\Contracts\Gateways\NotifierInterface;
use Illuminate\Contracts\Notifications\Dispatcher;
use Override;

final class LaravelNotifier implements NotifierInterface
{
    public function __construct(
        private readonly Dispatcher $dispatcher,
    ) {}

    #[Override]
    public function postLiked(User $recipient, User $fan, Post $post, Like $like): void
    {
        $this->dispatcher->send($recipient, new PostLiked($fan, $post, $like));
    }

    #[Override]
    public function postCommented(User $recipient, User $author, Post $post, Comment $comment): void
    {
        $this->dispatcher->send($recipient, new PostCommented($author, $post, $comment));
    }

    #[Override]
    public function userSubscribed(User $recipient, UsersRelation $relation, User $actor): void
    {
        $this->dispatcher->send($recipient, new UserSubscribed($relation, $actor));
    }
}
