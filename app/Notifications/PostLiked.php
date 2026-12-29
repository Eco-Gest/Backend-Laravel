<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\Like;
use App\Models\Post;
use App\Models\User;
use App\Notifications\Channels\PusherBeamsChannel;
use App\Notifications\Contracts\SendsPushNotification;
use App\Notifications\Messages\PushMessage;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;
use Override;

final class PostLiked extends Notification implements SendsPushNotification
{
    use Queueable;

    public readonly string $message;

    public function __construct(
        public readonly User $user,
        public readonly Post $post,
        public readonly Like $like,
    ) {
        $this->message = $user->username . ' a liké votre publication !';
    }

    /** @return list<string> */
    public function via(): array
    {
        return ['database', 'broadcast', PusherBeamsChannel::class];
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return ['like_id' => $this->like->id];
    }

    public function toBroadcast(): BroadcastMessage
    {
        return new BroadcastMessage(['message' => $this->message, 'post_id' => $this->post->id]);
    }

    /** @return list<PrivateChannel> */
    #[Override]
    public function broadcastOn(): array
    {
        return [new PrivateChannel('like.user.' . $this->post->author_id)];
    }

    #[Override]
    public function toPushNotification(): PushMessage
    {
        return new PushMessage('user-' . $this->post->author_id, 'Nouveau like', $this->message);
    }
}
