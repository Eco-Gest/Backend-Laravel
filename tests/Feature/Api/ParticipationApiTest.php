<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

final class ParticipationApiTest extends ApiTestCase
{
    public function test_participants_of_a_post_are_listed_with_their_user(): void
    {
        $me = $this->actingAsUser($this->createUser());
        $post = $this->createChallenge($me);
        $this->participate($me, $post);

        $this->getJson("api/posts/{$post->id}/participants")
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.users.id', $me->id);
    }

    public function test_a_user_joins_a_challenge(): void
    {
        $me = $this->actingAsUser($this->createUser());
        $post = $this->createChallenge($this->createUser());

        $this->postJson("api/posts/{$post->id}/participants")
            ->assertOk()
            ->assertJsonPath('participant_id', $me->id)
            ->assertJsonPath('is_completed', false);

        $this->assertDatabaseHas('user_point_category', ['user_id' => $me->id, 'category_id' => $post->category_id]);
    }

    public function test_a_user_cannot_join_twice(): void
    {
        $me = $this->actingAsUser($this->createUser());
        $post = $this->createChallenge($this->createUser());
        $this->participate($me, $post);

        $this->postJson("api/posts/{$post->id}/participants")->assertStatus(400);
    }

    public function test_joining_an_unknown_post_fails(): void
    {
        $this->actingAsUser($this->createUser());

        $this->postJson('api/posts/999999/participants')->assertNotFound();
    }

    public function test_a_participant_updates_his_participation(): void
    {
        $me = $this->actingAsUser($this->createUser());
        $post = $this->createChallenge($this->createUser());
        $this->participate($me, $post);

        $this->patchJson("api/posts/{$post->id}/participants", ['is_completed' => true])
            ->assertOk()
            ->assertJsonPath('is_completed', true);
    }

    public function test_ending_a_challenge_marks_the_participation_as_completed(): void
    {
        // Écart E-17 de la SFD : les points du défi sont attribués à son auteur au lieu du participant ;
        // ce test ne vérifie donc que la clôture de la participation.
        $me = $this->actingAsUser($this->createUser());
        $post = $this->createChallenge($this->createUser(), [
            'level' => 'medium',
            'start_date' => '2026-01-01',
            'end_date' => '2026-01-07',
        ]);
        $this->participate($me, $post);
        $this->points($me, $post->category_id);

        $this->patchJson("api/posts/{$post->id}/participants/completed")
            ->assertOk()
            ->assertJsonPath('is_completed', true);

        $this->assertDatabaseHas('user_post_participation', ['post_id' => $post->id, 'participant_id' => $me->id, 'is_completed' => true]);
    }

    public function test_ending_a_challenge_without_participation_fails(): void
    {
        $this->actingAsUser($this->createUser());
        $post = $this->createChallenge($this->createUser());

        $this->patchJson("api/posts/{$post->id}/participants/completed")->assertNotFound();
    }

    public function test_leaving_a_challenge_is_currently_forbidden(): void
    {
        // Écart E-07 de la SFD : le contrôle d'accès porte sur un identifiant et refuse toujours
        $me = $this->actingAsUser($this->createUser());
        $post = $this->createChallenge($this->createUser());
        $this->participate($me, $post);

        $this->deleteJson("api/posts/{$post->id}/participants/{$me->id}")->assertForbidden();
    }

    public function test_history_of_a_user_lists_his_participations(): void
    {
        $me = $this->actingAsUser($this->createUser());
        $action = $this->createAction($me);
        $done = $this->createChallenge($this->createUser());
        $running = $this->createChallenge($this->createUser());
        $next = $this->createChallenge($this->createUser(), [
            'start_date' => now()->addDays(5)->toDateString(),
            'end_date' => now()->addDays(9)->toDateString(),
        ]);
        $expired = $this->createChallenge($this->createUser(), [
            'start_date' => now()->subDays(9)->toDateString(),
            'end_date' => now()->subDays(5)->toDateString(),
        ]);
        $this->participate($me, $action, true);
        $this->participate($me, $done, true);
        $this->participate($me, $running);
        $this->participate($me, $next);
        $this->participate($me, $expired);

        $this->getJson("api/users/{$me->id}/posts")->assertOk()->assertJsonCount(5);
        $this->assertSame([$action->id], array_column($this->getJson("api/users/{$me->id}/actions")->assertOk()->json(), 'id'));
        $this->assertSame([$done->id], array_column($this->getJson("api/users/{$me->id}/challenges/completed")->assertOk()->json(), 'id'));
        $this->assertEqualsCanonicalizing(
            [$running->id, $next->id, $expired->id],
            array_column($this->getJson("api/users/{$me->id}/challenges/in-progress")->assertOk()->json(), 'id'),
        );
        $this->assertSame([$next->id], array_column($this->getJson("api/users/{$me->id}/challenges/next")->assertOk()->json(), 'id'));
        // Écart E-05 de la SFD : la liste des défis abandonnés est toujours vide
        $this->getJson("api/users/{$me->id}/challenges/abandoned")->assertOk()->assertJsonCount(0);
    }

    public function test_history_of_a_private_user_not_followed_is_forbidden(): void
    {
        $this->actingAsUser($this->createUser());
        $private = $this->createPrivateUser();

        foreach (['posts', 'actions', 'challenges/completed', 'challenges/in-progress', 'challenges/next', 'challenges/abandoned'] as $list) {
            $this->getJson("api/users/{$private->id}/{$list}")->assertForbidden();
        }
    }
}
