<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Notifications\UserSubscribed;
use Illuminate\Support\Facades\Notification;

final class RelationApiTest extends ApiTestCase
{
    public function test_subscribing_to_a_public_account_is_immediate_and_notifies(): void
    {
        $me = $this->actingAsUser($this->createUser());
        $other = $this->createUser();

        $this->postJson("api/users/{$other->id}/subscribe")
            ->assertOk()
            ->assertJsonPath('status', 'approved')
            ->assertJsonPath('follower_id', $me->id);

        Notification::assertSentTo(
            $other,
            static fn(UserSubscribed $notification): bool => $notification->message === "{$me->username} vous suit maintenant !",
        );
    }

    public function test_subscribing_to_a_private_account_creates_a_pending_request_and_notifies(): void
    {
        $me = $this->actingAsUser($this->createUser());
        $other = $this->createPrivateUser();

        $this->postJson("api/users/{$other->id}/subscribe")
            ->assertOk()
            ->assertJsonPath('status', 'pending')
            ->assertJsonPath('follower_id', $me->id);

        Notification::assertSentTo($other, UserSubscribed::class);
    }

    public function test_subscribing_twice_fails(): void
    {
        $me = $this->actingAsUser($this->createUser());
        $other = $this->createUser();
        $this->relate($me, $other, 'pending');

        $this->postJson("api/users/{$other->id}/subscribe")->assertStatus(400);
    }

    public function test_subscribing_to_myself_fails(): void
    {
        $me = $this->actingAsUser($this->createUser());

        $this->postJson("api/users/{$me->id}/subscribe")
            ->assertStatus(400)
            ->assertJsonPath('error', 'Impossible to subscribe to yourself');
    }

    public function test_accepting_a_request_approves_it(): void
    {
        $me = $this->actingAsUser($this->createUser());
        $follower = $this->createUser();
        $this->relate($follower, $me, 'pending');

        $this->postJson("api/users/{$follower->id}/accept-subscription-request")
            ->assertOk()
            ->assertJsonPath('status', 'approved');

        Notification::assertSentTo($follower, UserSubscribed::class);
        Notification::assertNotSentTo($me, UserSubscribed::class);
    }

    public function test_accepting_a_missing_request_fails(): void
    {
        $this->actingAsUser($this->createUser());
        $other = $this->createUser();

        $this->postJson("api/users/{$other->id}/accept-subscription-request")->assertNotFound();
    }

    public function test_declining_a_request_deletes_it(): void
    {
        $me = $this->actingAsUser($this->createUser());
        $follower = $this->createUser();
        $this->relate($follower, $me, 'pending');

        $this->deleteJson("api/users/{$follower->id}/decline-subscription-request")->assertOk();

        $this->assertDatabaseMissing('users_relation', ['follower_id' => $follower->id, 'following_id' => $me->id]);
    }

    public function test_declining_a_missing_request_fails(): void
    {
        $this->actingAsUser($this->createUser());
        $other = $this->createUser();

        $this->deleteJson("api/users/{$other->id}/decline-subscription-request")->assertNotFound();
    }

    public function test_cancelling_my_request_deletes_it(): void
    {
        $me = $this->actingAsUser($this->createUser());
        $other = $this->createUser();
        $this->relate($me, $other, 'pending');

        $this->deleteJson("api/users/{$other->id}/cancel-subscription-request")->assertOk();

        $this->assertDatabaseMissing('users_relation', ['follower_id' => $me->id, 'following_id' => $other->id]);
    }

    public function test_unsubscribing_deletes_the_approved_subscription(): void
    {
        $me = $this->actingAsUser($this->createUser());
        $other = $this->createUser();
        $this->relate($me, $other);

        $this->deleteJson("api/users/{$other->id}/unsubscribe")->assertOk();

        $this->assertDatabaseMissing('users_relation', ['follower_id' => $me->id, 'following_id' => $other->id]);
    }

    public function test_unsubscribing_without_subscription_fails(): void
    {
        $this->actingAsUser($this->createUser());
        $other = $this->createUser();

        $this->deleteJson("api/users/{$other->id}/unsubscribe")->assertNotFound();
    }

    public function test_removing_a_follower_deletes_his_subscription(): void
    {
        $me = $this->actingAsUser($this->createUser());
        $follower = $this->createUser();
        $this->relate($follower, $me);

        $this->deleteJson("api/remove-follower/{$follower->id}")->assertOk();

        $this->assertDatabaseMissing('users_relation', ['follower_id' => $follower->id, 'following_id' => $me->id]);
    }

    public function test_blocking_a_user_without_relation_creates_a_block(): void
    {
        $me = $this->actingAsUser($this->createUser());
        $other = $this->createUser();

        $this->postJson("api/users/{$other->id}/block")->assertOk();

        $this->assertDatabaseHas('users_relation', ['follower_id' => $me->id, 'following_id' => $other->id, 'status' => 'blocked']);
    }

    public function test_blocking_a_followed_user_turns_the_subscription_into_a_block_and_removes_his_subscription(): void
    {
        $me = $this->actingAsUser($this->createUser());
        $other = $this->createUser();
        $this->relate($me, $other);
        $this->relate($other, $me);

        $this->postJson("api/users/{$other->id}/block")->assertOk();

        $this->assertDatabaseHas('users_relation', ['follower_id' => $me->id, 'following_id' => $other->id, 'status' => 'blocked']);
        $this->assertDatabaseMissing('users_relation', ['follower_id' => $other->id, 'following_id' => $me->id]);
    }

    public function test_unblocking_deletes_the_block(): void
    {
        $me = $this->actingAsUser($this->createUser());
        $other = $this->createUser();
        $this->relate($me, $other, 'blocked');

        $this->deleteJson("api/users/{$other->id}/unblock")->assertOk();

        $this->assertDatabaseMissing('users_relation', ['follower_id' => $me->id, 'following_id' => $other->id]);
    }

    public function test_a_blocked_user_cannot_see_my_posts(): void
    {
        $me = $this->createUser();
        $post = $this->createAction($me);
        $blocked = $this->actingAsUser($this->createUser());
        $this->relate($me, $blocked, 'blocked');

        $this->getJson("api/posts/{$post->id}")->assertForbidden();
    }

    public function test_subscribing_to_a_user_i_blocked_fails(): void
    {
        $me = $this->actingAsUser($this->createUser());
        $blocked = $this->createUser();
        $this->relate($me, $blocked, 'blocked');

        $this->postJson("api/users/{$blocked->id}/subscribe")
            ->assertStatus(400)
            ->assertJsonPath('error', 'Unblock the user before subscribing.');

        $this->assertDatabaseHas('users_relation', ['follower_id' => $me->id, 'following_id' => $blocked->id, 'status' => 'blocked']);
    }
}
