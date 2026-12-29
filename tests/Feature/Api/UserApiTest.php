<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

use App\Models\Post;
use App\Models\User;

final class UserApiTest extends ApiTestCase
{
    public function test_me_returns_profile_with_badge_relations_and_total_points(): void
    {
        $user = $this->actingAsUser($this->createUser());
        $this->points($user, self::CATEGORY_MOBILITY, 30, 30);
        $this->points($user, self::CATEGORY_FOOD, 20, 20);

        $this->getJson('api/me')
            ->assertOk()
            ->assertJsonPath('id', $user->id)
            ->assertJsonPath('total_point', 50)
            ->assertJsonPath('badge.title', 'Jeune Pousse')
            ->assertJsonStructure(['user_trophy', 'user_post_participation', 'follower', 'following'])
            ->assertJsonMissingPath('password');
    }

    public function test_me_requires_authentication(): void
    {
        $this->getJson('api/me')->assertUnauthorized();
    }

    public function test_update_profile_changes_the_given_fields(): void
    {
        $user = $this->actingAsUser($this->createUser());

        $this->patchJson('api/me', ['biography' => 'Zéro déchet', 'position' => 'Lyon', 'is_private' => true])
            ->assertOk()
            ->assertJsonPath('biography', 'Zéro déchet')
            ->assertJsonPath('is_private', true);

        $this->assertDatabaseHas('users', ['id' => $user->id, 'position' => 'Lyon']);
    }

    public function test_update_profile_validates_the_email(): void
    {
        $this->actingAsUser($this->createUser());

        $this->patchJson('api/me', ['email' => 'not-an-email'])->assertUnprocessable();
    }

    public function test_delete_account_removes_the_user_and_his_actions_but_keeps_his_challenges(): void
    {
        $user = $this->actingAsUser($this->createUser());
        $action = $this->createAction($user);
        $challenge = $this->createChallenge($user);

        $this->deleteJson('api/me')->assertOk();

        $this->assertDatabaseMissing('users', ['id' => $user->id]);
        $this->assertDatabaseMissing('posts', ['id' => $action->id]);
        $this->assertDatabaseHas('posts', ['id' => $challenge->id, 'author_id' => null]);
    }

    public function test_show_returns_the_full_profile_of_a_public_user(): void
    {
        $this->actingAsUser($this->createUser());
        $other = $this->createUser();
        $this->trophy($other, self::CATEGORY_MOBILITY);

        $this->getJson("api/users/{$other->id}")
            ->assertOk()
            ->assertJsonPath('id', $other->id)
            ->assertJsonCount(1, 'user_trophy');
    }

    public function test_show_hides_the_content_of_a_private_user_not_followed(): void
    {
        $this->actingAsUser($this->createUser());
        $private = $this->createPrivateUser();
        $this->trophy($private, self::CATEGORY_MOBILITY);

        $this->getJson("api/users/{$private->id}")
            ->assertOk()
            ->assertJsonPath('username', $private->username)
            ->assertJsonPath('userTrophy', [])
            ->assertJsonPath('following', [])
            ->assertJsonMissingPath('user_trophy');
    }

    public function test_show_hides_the_content_of_a_user_i_blocked(): void
    {
        $me = $this->actingAsUser($this->createUser());
        $blocked = $this->createUser();
        $this->relate($me, $blocked, 'blocked');
        $this->trophy($blocked, self::CATEGORY_MOBILITY);

        $this->getJson("api/users/{$blocked->id}")
            ->assertOk()
            ->assertJsonPath('userTrophy', [])
            ->assertJsonMissingPath('user_trophy');
    }

    public function test_show_returns_404_for_an_unknown_user(): void
    {
        $this->actingAsUser($this->createUser());

        $this->getJson('api/users/999999')->assertNotFound();
    }

    public function test_seeded_user_has_his_seeded_posts(): void
    {
        $user = User::query()->findOrFail(1);

        $this->assertGreaterThan(0, Post::query()->where('author_id', $user->id)->count());
    }

    public function test_the_badge_cannot_be_chosen_by_the_user(): void
    {
        // Écart E-09 : le badge est calculé à partir des points
        $me = $this->actingAsUser($this->createUser());

        $this->patchJson('api/me', ['badge_id' => 5, 'position' => 'Lyon'])
            ->assertOk()
            ->assertJsonPath('badge_id', 1)
            ->assertJsonPath('position', 'Lyon');

        $this->assertSame(1, $me->fresh()?->badge_id);
    }
}
