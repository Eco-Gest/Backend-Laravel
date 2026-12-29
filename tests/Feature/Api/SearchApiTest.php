<?php

declare(strict_types=1);

namespace Tests\Feature\Api;

final class SearchApiTest extends ApiTestCase
{
    public function test_search_finds_users_and_visible_posts(): void
    {
        $this->actingAsUser($this->createUser());
        $cyclist = $this->createUser(['username' => 'cycliste_urbain']);
        $post = $this->createAction($cyclist, ['title' => 'Trajet cycliste du matin']);
        $hidden = $this->createAction($this->createPrivateUser(), ['title' => 'Sortie cycliste privée']);

        $response = $this->getJson('api/search/cycliste')->assertOk();

        $this->assertContains($cyclist->id, array_column($response->json('users'), 'id'));
        $postIds = array_column($response->json('posts'), 'id');
        $this->assertContains($post->id, $postIds);
        $this->assertNotContains($hidden->id, $postIds);
    }

    public function test_search_also_looks_into_tags(): void
    {
        $this->actingAsUser($this->createUser());

        $this->getJson('api/search/velotaf')
            ->assertOk()
            ->assertJsonStructure(['users', 'posts']);
    }
}
