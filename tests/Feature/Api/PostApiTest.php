<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Models\Post;
use App\Models\Tag;
use App\Models\UserPointCategory;

final class PostApiTest extends ApiTestCase
{
    public function test_feed_lists_visible_posts_and_hides_private_authors_not_followed(): void
    {
        $me = $this->actingAsUser($this->createUser());
        $visible = $this->createAction($me);
        $hidden = $this->createAction($this->createPrivateUser());

        $response = $this->getJson('api/posts?page=1')->assertOk();

        $ids = array_column($response->json(), 'id');
        $this->assertContains($visible->id, $ids);
        $this->assertNotContains($hidden->id, $ids);
        $response->assertJsonStructure([['id', 'category', 'tags', 'like', 'comment', 'user_post_participation', 'user']]);
    }

    public function test_feed_shows_posts_of_a_private_user_i_follow(): void
    {
        $me = $this->actingAsUser($this->createUser());
        $private = $this->createPrivateUser();
        $this->relate($me, $private);
        $post = $this->createAction($private);

        $ids = array_column($this->getJson('api/posts')->assertOk()->json(), 'id');

        $this->assertContains($post->id, $ids);
    }

    public function test_creating_an_action_awards_points_and_attaches_tags(): void
    {
        $me = $this->actingAsUser($this->createUser());

        $response = $this->postJson('api/posts', [
            'category_id' => self::CATEGORY_MOBILITY,
            'type' => 'action',
            'level' => 'hard',
            'title' => 'Vélotaf',
            'tags' => [['label' => 'velotaf'], ['label' => 'nouveau-tag']],
        ])->assertOk()->assertJsonPath('author_id', $me->id);

        $post = Post::query()->findOrFail($response->json('id'));
        $this->assertSame(['nouveau-tag', 'velotaf'], $post->tags->pluck('label')->sort()->values()->all());
        $this->assertDatabaseHas('user_post_participation', ['post_id' => $post->id, 'participant_id' => $me->id, 'is_completed' => true]);
        $this->assertDatabaseHas('user_point_category', ['user_id' => $me->id, 'category_id' => self::CATEGORY_MOBILITY, 'total_point' => 30]);
    }

    public function test_creating_a_challenge_awards_no_points_yet(): void
    {
        $me = $this->actingAsUser($this->createUser());

        $this->postJson('api/posts', [
            'category_id' => self::CATEGORY_MOBILITY,
            'type' => 'challenge',
            'level' => 'easy',
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(3)->toDateString(),
        ])->assertOk()->assertJsonPath('type', 'challenge');

        $this->assertDatabaseHas('user_point_category', ['user_id' => $me->id, 'category_id' => self::CATEGORY_MOBILITY, 'total_point' => 0]);
    }

    public function test_creating_a_post_in_an_unknown_category_fails(): void
    {
        $this->actingAsUser($this->createUser());

        $this->postJson('api/posts', ['category_id' => 999, 'type' => 'action', 'level' => 'easy'])
            ->assertNotFound()
            ->assertJsonPath('error', 'Category not found.');
    }

    public function test_creating_a_post_validates_required_fields(): void
    {
        $this->actingAsUser($this->createUser());

        $this->postJson('api/posts', ['category_id' => self::CATEGORY_MOBILITY])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['type', 'level']);
    }

    public function test_show_returns_a_visible_post_with_its_relations(): void
    {
        $me = $this->actingAsUser($this->createUser());
        $post = $this->createAction($me);
        $this->comment($me, $post);

        $this->getJson("api/posts/{$post->id}")
            ->assertOk()
            ->assertJsonPath('id', $post->id)
            ->assertJsonCount(1, 'comment');
    }

    public function test_show_forbids_a_post_of_a_private_user_not_followed(): void
    {
        $this->actingAsUser($this->createUser());
        $post = $this->createAction($this->createPrivateUser());

        $this->getJson("api/posts/{$post->id}")->assertForbidden();
    }

    public function test_show_returns_404_for_an_unknown_post(): void
    {
        $this->actingAsUser($this->createUser());

        $this->getJson('api/posts/999999')->assertNotFound();
    }

    public function test_author_updates_his_action_and_points_are_recomputed(): void
    {
        $me = $this->actingAsUser($this->createUser());
        $post = $this->createAction($me, ['level' => 'easy']);
        $this->participate($me, $post, true);
        $this->points($me, self::CATEGORY_MOBILITY, 10, 10);
        $post->tags()->attach(1);

        $this->putJson("api/posts/{$post->id}", [
            'category_id' => self::CATEGORY_MOBILITY,
            'level' => 'hard',
            'title' => 'Titre modifié',
            'tags' => [['label' => 'autre-tag']],
        ])->assertOk()->assertJsonPath('title', 'Titre modifié');

        $this->assertSame(['autre-tag'], $post->fresh()?->tags->pluck('label')->all());
        $this->assertSame(30, UserPointCategory::query()->where(['user_id' => $me->id, 'category_id' => self::CATEGORY_MOBILITY])->value('current_point'));
    }

    public function test_lowering_the_level_of_an_action_removes_points(): void
    {
        $me = $this->actingAsUser($this->createUser());
        $post = $this->createAction($me, ['level' => 'hard']);
        $this->participate($me, $post, true);
        $this->points($me, self::CATEGORY_MOBILITY, 30, 30);

        $this->putJson("api/posts/{$post->id}", ['category_id' => self::CATEGORY_MOBILITY, 'level' => 'easy'])->assertOk();

        $this->assertSame(10, UserPointCategory::query()->where(['user_id' => $me->id, 'category_id' => self::CATEGORY_MOBILITY])->value('current_point'));
    }

    public function test_moving_an_action_to_another_category_moves_the_points(): void
    {
        $me = $this->actingAsUser($this->createUser());
        $post = $this->createAction($me, ['level' => 'medium']);
        $this->participate($me, $post, true);
        $this->points($me, self::CATEGORY_MOBILITY, 20, 20);

        $this->putJson("api/posts/{$post->id}", ['category_id' => self::CATEGORY_FOOD, 'level' => 'medium'])->assertOk();

        $this->assertSame(0, UserPointCategory::query()->where(['user_id' => $me->id, 'category_id' => self::CATEGORY_MOBILITY])->value('current_point'));
        $this->assertSame(20, UserPointCategory::query()->where(['user_id' => $me->id, 'category_id' => self::CATEGORY_FOOD])->value('current_point'));
    }

    public function test_updating_a_challenge_requires_its_dates(): void
    {
        $me = $this->actingAsUser($this->createUser());
        $post = $this->createChallenge($me);

        $this->putJson("api/posts/{$post->id}", ['category_id' => self::CATEGORY_MOBILITY, 'type' => 'challenge', 'level' => 'easy'])
            ->assertStatus(400);
    }

    public function test_updating_a_challenge_with_dates_succeeds(): void
    {
        $me = $this->actingAsUser($this->createUser());
        $post = $this->createChallenge($me);

        $this->putJson("api/posts/{$post->id}", [
            'category_id' => self::CATEGORY_MOBILITY,
            'type' => 'challenge',
            'level' => 'hard',
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(10)->toDateString(),
        ])->assertOk()->assertJsonPath('level', 'hard');
    }

    public function test_a_post_with_other_participants_cannot_be_updated(): void
    {
        $me = $this->actingAsUser($this->createUser());
        $post = $this->createChallenge($me);
        $this->participate($me, $post);
        $this->participate($this->createUser(), $post);

        $this->putJson("api/posts/{$post->id}", ['category_id' => self::CATEGORY_MOBILITY, 'level' => 'easy'])
            ->assertStatus(409);
    }

    public function test_only_the_author_can_update_a_post(): void
    {
        $this->actingAsUser($this->createUser());
        $post = $this->createAction($this->createUser());

        $this->putJson("api/posts/{$post->id}", ['category_id' => self::CATEGORY_MOBILITY, 'level' => 'easy'])
            ->assertForbidden();
    }

    public function test_author_deletes_his_post(): void
    {
        $me = $this->actingAsUser($this->createUser());
        $post = $this->createAction($me);

        $this->deleteJson("api/posts/{$post->id}")->assertOk();

        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }

    public function test_only_the_author_can_delete_a_post(): void
    {
        $this->actingAsUser($this->createUser());
        $post = $this->createAction($this->createUser());

        $this->deleteJson("api/posts/{$post->id}")->assertForbidden();
        $this->assertDatabaseHas('posts', ['id' => $post->id]);
    }

    public function test_posts_by_tag_lists_the_visible_posts_of_the_tag(): void
    {
        $me = $this->actingAsUser($this->createUser());
        $visible = $this->createAction($me);
        $hidden = $this->createAction($this->createPrivateUser());
        $tag = Tag::query()->create(['label' => 'mon-tag']);
        $visible->tags()->attach($tag->id);
        $hidden->tags()->attach($tag->id);

        $ids = array_column($this->getJson('api/posts-by-tag/mon-tag')->assertOk()->json(), 'id');

        $this->assertSame([$visible->id], $ids);
        $this->getJson('api/posts-by-tag/inconnu')->assertNotFound()->assertJsonPath('error', 'Tag not found.');
    }

    public function test_a_label_sent_twice_is_attached_once(): void
    {
        $this->actingAsUser($this->createUser());

        $id = $this->postJson('api/posts', [
            'category_id' => self::CATEGORY_MOBILITY,
            'type' => 'action',
            'level' => 'easy',
            'tags' => [['label' => 'doublon'], ['label' => 'doublon']],
        ])->assertOk()->json('id');

        $this->assertSame(['doublon'], Post::query()->findOrFail($id)->tags->pluck('label')->all());
    }
}
