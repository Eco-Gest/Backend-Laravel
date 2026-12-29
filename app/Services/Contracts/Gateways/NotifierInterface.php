<?php

declare(strict_types=1);

namespace App\Services\Contracts\Gateways;

use App\Models\Comment;
use App\Models\Like;
use App\Models\Post;
use App\Models\User;
use App\Models\UsersRelation;

/** Notifications en base, temps réel (Pusher Channels) et push mobile (Pusher Beams). */
interface NotifierInterface
{
    public function postLiked(User $recipient, User $fan, Post $post, Like $like): void;

    public function postCommented(User $recipient, User $author, Post $post, Comment $comment): void;

    public function userSubscribed(User $recipient, UsersRelation $relation, User $actor): void;
}
