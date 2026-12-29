<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Notifications\Channels\PusherBeamsChannel;
use App\Notifications\PostCommented;
use App\Notifications\PostLiked;
use App\Notifications\UserSubscribed;
use Illuminate\Broadcasting\PrivateChannel;
use Tests\Support\BuildsDomain;
use Tests\TestCase;

final class NotificationsTest extends TestCase
{
    use BuildsDomain;

    private const CHANNELS = ['database', 'broadcast', PusherBeamsChannel::class];

    public function test_post_liked_notification(): void
    {
        $fan = $this->createUser();
        $author = $this->createUser();
        $post = $this->createAction($author);
        $like = $this->like($fan, $post);

        $notification = new PostLiked($fan, $post, $like);

        $this->assertSame(self::CHANNELS, $notification->via());
        $this->assertSame(['like_id' => $like->id], $notification->toArray());
        $this->assertSame(
            ['message' => "{$fan->username} a liké votre publication !", 'post_id' => $post->id],
            $notification->toBroadcast()->data,
        );
        $this->assertEquals([new PrivateChannel('like.user.' . $author->id)], $notification->broadcastOn());

        $push = $notification->toPushNotification();
        $this->assertSame('user-' . $author->id, $push->interest);
        $this->assertSame('Nouveau like', $push->title);
    }

    public function test_post_commented_notification(): void
    {
        $fan = $this->createUser();
        $author = $this->createUser();
        $post = $this->createAction($author);
        $comment = $this->comment($fan, $post);

        $notification = new PostCommented($fan, $post, $comment);

        $this->assertSame(self::CHANNELS, $notification->via());
        $this->assertSame(['comment_id' => $comment->id], $notification->toArray());
        $this->assertSame(
            ['message' => "{$fan->username} a commenté votre publication !", 'post_id' => $post->id],
            $notification->toBroadcast()->data,
        );
        $this->assertEquals([new PrivateChannel('comment.user.' . $author->id)], $notification->broadcastOn());
        $this->assertSame('Nouveau commentaire', $notification->toPushNotification()->title);
    }

    public function test_subscription_request_notifies_the_followed_user(): void
    {
        $follower = $this->createUser();
        $followed = $this->createUser();
        $relation = $this->relate($follower, $followed, 'pending');

        $notification = new UserSubscribed($relation, $follower);

        $this->assertSame(self::CHANNELS, $notification->via());
        $this->assertSame(['subscription_id' => $relation->id], $notification->toArray());
        $this->assertSame(
            ['message' => "{$follower->username} a demandé à vous suivre !", 'subscription' => $follower->id],
            $notification->toBroadcast()->data,
        );
        $this->assertEquals([new PrivateChannel('subscription.user.' . $followed->id)], $notification->broadcastOn());

        $push = $notification->toPushNotification();
        $this->assertSame('user-' . $followed->id, $push->interest);
        $this->assertSame('Nouvelle demande', $push->title);
    }

    public function test_subscription_accepted_notifies_the_follower(): void
    {
        $follower = $this->createUser();
        $followed = $this->createUser();
        $relation = $this->relate($follower, $followed, 'approved');

        $notification = new UserSubscribed($relation, $followed);

        $this->assertSame("{$followed->username} a accepté votre demande d'invitation !", $notification->message);
        $this->assertSame($followed->id, $notification->toBroadcast()->data['subscription']);
        $this->assertEquals([new PrivateChannel('subscription.user.' . $follower->id)], $notification->broadcastOn());

        $push = $notification->toPushNotification();
        $this->assertSame('user-' . $follower->id, $push->interest);
        $this->assertSame('Nouveau follower', $push->title);
    }

    public function test_direct_subscription_notifies_the_followed_user(): void
    {
        $follower = $this->createUser();
        $followed = $this->createUser();

        $notification = new UserSubscribed($this->relate($follower, $followed, 'approved'), $follower);

        $this->assertSame("{$follower->username} vous suit maintenant !", $notification->message);
        $this->assertEquals([new PrivateChannel('subscription.user.' . $followed->id)], $notification->broadcastOn());
        $this->assertSame('Nouveau follower', $notification->toPushNotification()->title);
    }
}
