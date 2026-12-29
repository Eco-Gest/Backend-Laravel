<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Notifications\PostCommented;
use App\Notifications\PostLiked;
use Illuminate\Support\Facades\Notification;

final class SocialApiTest extends ApiTestCase
{
    public function test_liking_a_post_notifies_its_author(): void
    {
        $me = $this->actingAsUser($this->createUser());
        $author = $this->createUser();
        $post = $this->createAction($author);

        $this->postJson("api/posts/{$post->id}/likes")
            ->assertOk()
            ->assertJsonPath('user_id', $me->id);

        Notification::assertSentTo($author, PostLiked::class);
    }

    public function test_liking_my_own_post_sends_no_notification(): void
    {
        $me = $this->actingAsUser($this->createUser());
        $post = $this->createAction($me);

        $this->postJson("api/posts/{$post->id}/likes")->assertOk();

        Notification::assertNothingSent();
    }

    public function test_a_post_cannot_be_liked_twice(): void
    {
        $me = $this->actingAsUser($this->createUser());
        $post = $this->createAction($this->createUser());
        $this->like($me, $post);

        $this->postJson("api/posts/{$post->id}/likes")->assertStatus(400);
    }

    public function test_liking_an_unknown_post_fails(): void
    {
        $this->actingAsUser($this->createUser());

        $this->postJson('api/posts/999999/likes')->assertNotFound();
    }

    public function test_unliking_removes_the_like(): void
    {
        $me = $this->actingAsUser($this->createUser());
        $post = $this->createAction($this->createUser());
        $this->like($me, $post);

        $this->deleteJson("api/posts/{$post->id}/likes")->assertOk();

        $this->assertDatabaseMissing('likes', ['post_id' => $post->id, 'user_id' => $me->id]);
    }

    public function test_unliking_a_post_not_liked_fails(): void
    {
        $this->actingAsUser($this->createUser());
        $post = $this->createAction($this->createUser());

        $this->deleteJson("api/posts/{$post->id}/likes")->assertStatus(400);
    }

    public function test_unliking_an_unknown_post_fails(): void
    {
        $this->actingAsUser($this->createUser());

        $this->deleteJson('api/posts/999999/likes')->assertNotFound();
    }

    public function test_commenting_notifies_the_other_participants(): void
    {
        $me = $this->actingAsUser($this->createUser());
        $author = $this->createUser();
        $post = $this->createChallenge($author);
        $this->participate($author, $post);
        $this->participate($me, $post);

        $this->postJson("api/posts/{$post->id}/comments", ['content' => 'Je te rejoins !'])
            ->assertOk()
            ->assertJsonPath('content', 'Je te rejoins !');

        Notification::assertSentTo($author, PostCommented::class);
        Notification::assertNotSentTo($me, PostCommented::class);
    }

    public function test_a_comment_requires_a_content(): void
    {
        $this->actingAsUser($this->createUser());
        $post = $this->createAction($this->createUser());

        $this->postJson("api/posts/{$post->id}/comments")->assertUnprocessable();
    }

    public function test_the_author_updates_his_comment(): void
    {
        $me = $this->actingAsUser($this->createUser());
        $comment = $this->comment($me, $this->createAction($this->createUser()));

        $this->patchJson("api/posts/comments/{$comment->id}", ['content' => 'Modifié'])
            ->assertOk()
            ->assertJsonPath('content', 'Modifié');
    }

    public function test_the_author_deletes_his_comment(): void
    {
        $me = $this->actingAsUser($this->createUser());
        $comment = $this->comment($me, $this->createAction($this->createUser()));

        $this->deleteJson("api/posts/comments/{$comment->id}")->assertOk();

        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }

    public function test_updating_an_unknown_comment_fails(): void
    {
        $this->actingAsUser($this->createUser());

        $this->patchJson('api/posts/comments/999999', ['content' => 'x'])->assertNotFound();
    }

    public function test_only_the_author_can_update_or_delete_a_comment(): void
    {
        // Écart E-02
        $comment = $this->comment($this->createUser(), $this->createAction($this->createUser()));
        $this->actingAsUser($this->createUser());

        $this->patchJson("api/posts/comments/{$comment->id}", ['content' => 'Piraté'])->assertForbidden();
        $this->deleteJson("api/posts/comments/{$comment->id}")->assertForbidden();

        $this->assertDatabaseHas('comments', ['id' => $comment->id, 'content' => 'Bravo !']);
    }
}
