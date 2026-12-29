<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

final class GamificationApiTest extends ApiTestCase
{
    public function test_points_by_category_are_listed(): void
    {
        $me = $this->actingAsUser($this->createUser());
        $this->points($me, self::CATEGORY_MOBILITY, 40, 290);

        $this->getJson("api/users/{$me->id}/categories-points")
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.total_point', 290);
    }

    public function test_points_of_a_private_user_not_followed_are_hidden(): void
    {
        $this->actingAsUser($this->createUser());
        $private = $this->createPrivateUser();

        $this->getJson("api/users/{$private->id}/categories-points")->assertStatus(400);
        $this->getJson("api/users/{$private->id}/categories-points/" . self::CATEGORY_MOBILITY)->assertStatus(400);
    }

    public function test_points_in_one_category_are_returned(): void
    {
        $me = $this->actingAsUser($this->createUser());
        $this->points($me, self::CATEGORY_FOOD, 5, 5);

        $this->getJson("api/users/{$me->id}/categories-points/" . self::CATEGORY_FOOD)
            ->assertOk()
            ->assertJsonPath('current_point', 5);
        $this->getJson("api/users/{$me->id}/categories-points/" . self::CATEGORY_MOBILITY)->assertNotFound();
    }

    public function test_points_cannot_be_written_by_the_client(): void
    {
        // Écart E-08 : les points sont calculés uniquement par le serveur, aucune route d'écriture
        $me = $this->actingAsUser($this->createUser());
        $points = $this->points($me, self::CATEGORY_MOBILITY, 10, 10);

        $this->postJson("api/users/{$me->id}/categories-points", ['category_id' => self::CATEGORY_FOOD])->assertMethodNotAllowed();
        $this->putJson("api/users/{$me->id}/categories-points/{$points->id}", ['current_point' => 999])->assertMethodNotAllowed();
        $this->deleteJson("api/users/{$me->id}/categories-points/{$points->id}")->assertMethodNotAllowed();

        $this->assertDatabaseMissing('user_point_category', ['user_id' => $me->id, 'category_id' => self::CATEGORY_FOOD]);
        $this->assertDatabaseHas('user_point_category', ['id' => $points->id, 'current_point' => 10]);
    }

    public function test_trophies_are_listed_with_their_category(): void
    {
        $me = $this->actingAsUser($this->createUser());
        $this->trophy($me, self::CATEGORY_MOBILITY);

        $this->getJson("api/users/{$me->id}/trophies")
            ->assertOk()
            ->assertJsonPath('0.categories.id', self::CATEGORY_MOBILITY);
        $this->getJson("api/users/{$me->id}/trophies/" . self::CATEGORY_MOBILITY)
            ->assertOk()
            ->assertJsonPath('category_id', self::CATEGORY_MOBILITY);
        $this->getJson("api/users/{$me->id}/trophies/" . self::CATEGORY_FOOD)->assertNotFound();
    }

    public function test_trophies_of_a_private_user_not_followed_are_hidden(): void
    {
        $this->actingAsUser($this->createUser());
        $private = $this->createPrivateUser();

        $this->getJson("api/users/{$private->id}/trophies")->assertStatus(400);
        $this->getJson("api/users/{$private->id}/trophies/" . self::CATEGORY_MOBILITY)->assertStatus(400);
    }

    public function test_trophies_cannot_be_written_by_the_client(): void
    {
        // Écart E-08 : les trophées sont attribués uniquement par le calcul des points, aucune route d'écriture
        $me = $this->actingAsUser($this->createUser());
        $trophy = $this->trophy($this->createUser(), self::CATEGORY_MOBILITY);

        $this->postJson("api/users/{$me->id}/trophies", ['category_id' => self::CATEGORY_MOBILITY])->assertMethodNotAllowed();
        $this->putJson("api/users/{$me->id}/trophies/{$trophy->id}", ['category_id' => self::CATEGORY_FOOD])->assertMethodNotAllowed();
        $this->deleteJson("api/users/{$me->id}/trophies/{$trophy->id}")->assertMethodNotAllowed();

        $this->assertDatabaseMissing('user_trophy', ['user_id' => $me->id]);
        $this->assertDatabaseHas('user_trophy', ['id' => $trophy->id, 'category_id' => self::CATEGORY_MOBILITY]);
    }
}
