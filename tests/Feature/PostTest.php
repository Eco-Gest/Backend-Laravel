<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Post;
use Tests\TestCase;

final class PostTest extends TestCase
{
    /** Utilisateur créé par database/seeders/UserSeeder.php */
    private const SEEDED_USER = ['email' => 'augustin@ecogest.dev', 'password' => 'Password:123'];

    private const CATEGORY_ID = 7;

    public function test_a_challenge_can_be_created(): void
    {
        $this->withToken($this->login())
            ->postJson('api/posts', [
                'category_id' => self::CATEGORY_ID,
                'title' => 'title',
                'description' => 'description',
                'type' => 'challenge',
                'level' => 'hard',
                'tags' => [['label' => 'velotaf']],
                'start_date' => '2023-11-04',
                'end_date' => '2023-11-28',
            ])
            ->assertOk()
            ->assertJsonPath('type', 'challenge');
    }

    public function test_an_action_can_be_created(): void
    {
        $this->withToken($this->login())
            ->postJson('api/posts', [
                'category_id' => self::CATEGORY_ID,
                'title' => 'title',
                'description' => 'description',
                'type' => 'action',
                'level' => 'hard',
                'tags' => [['label' => 'velotaf']],
            ])
            ->assertOk()
            ->assertJsonPath('type', 'action');
    }

    public function test_a_challenge_without_dates_is_rejected(): void
    {
        $this->withToken($this->login())
            ->postJson('api/posts', [
                'category_id' => self::CATEGORY_ID,
                'type' => 'challenge',
                'level' => 'easy',
            ])
            ->assertStatus(400);
    }

    public function test_seeded_posts_have_category_level_and_type(): void
    {
        $post = Post::query()->firstOrFail();

        $this->assertNotNull($post->category_id);
        $this->assertNotNull($post->level);
        $this->assertNotNull($post->type);
    }

    private function login(): string
    {
        $response = $this->postJson('api/login', self::SEEDED_USER)->assertOk();

        return (string) $response->json('access_token');
    }
}
