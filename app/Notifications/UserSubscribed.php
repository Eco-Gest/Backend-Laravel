<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Models\User;
use App\Models\UsersRelation;
use App\Notifications\Channels\PusherBeamsChannel;
use App\Notifications\Contracts\SendsPushNotification;
use App\Notifications\Messages\PushMessage;
use App\Services\Enums\RelationStatus;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;
use Override;

/**
 * Demande reçue par un compte privé, nouvel abonné d'un compte public, ou demande acceptée.
 * `$user` est l'utilisateur à l'origine de la notification.
 */
final class UserSubscribed extends Notification implements SendsPushNotification
{
    use Queueable;

    public readonly string $message;

    public function __construct(
        public readonly UsersRelation $subscription,
        public readonly User $user,
    ) {
        $this->message = $user->username . match (true) {
            $this->isSentByFollowedUser() => " a accepté votre demande d'invitation !",
            $this->isRequest() => ' a demandé à vous suivre !',
            default => ' vous suit maintenant !',
        };
    }

    /** @return list<string> */
    public function via(): array
    {
        return ['database', 'broadcast', PusherBeamsChannel::class];
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return ['subscription_id' => $this->subscription->id];
    }

    public function toBroadcast(): BroadcastMessage
    {
        $subscriptionUserId = $this->isSentByFollowedUser()
            ? $this->subscription->following_id
            : $this->subscription->follower_id;

        return new BroadcastMessage(['message' => $this->message, 'subscription' => $subscriptionUserId]);
    }

    /** @return list<PrivateChannel> */
    #[Override]
    public function broadcastOn(): array
    {
        return [new PrivateChannel('subscription.user.' . $this->recipientId())];
    }

    #[Override]
    public function toPushNotification(): PushMessage
    {
        $title = $this->isRequest() ? 'Nouvelle demande' : 'Nouveau follower';

        return new PushMessage('user-' . $this->recipientId(), $title, $this->message);
    }

    private function isSentByFollowedUser(): bool
    {
        return $this->user->id === $this->subscription->following_id;
    }

    private function isRequest(): bool
    {
        return $this->subscription->status === RelationStatus::Pending->value;
    }

    private function recipientId(): int
    {
        return $this->isSentByFollowedUser() ? $this->subscription->follower_id : $this->subscription->following_id;
    }
}
