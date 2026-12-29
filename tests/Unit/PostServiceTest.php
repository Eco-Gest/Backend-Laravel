<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Services\PostService;
use App\Services\TagService;
use Tests\Support\BuildsDomain;
use Tests\TestCase;

final class PostServiceTest extends TestCase
{
    use BuildsDomain;

    public function test_a_challenge_author_is_registered_as_participant_with_zero_points(): void
    {
        $user = $this->createUser();
        $challenge = $this->createChallenge($user, ['end_date' => now()->subDay()->toDateString()]);

        $this->app->make(PostService::class)->addAuthorPostToUserPostParticipation($challenge);

        $this->assertDatabaseHas('user_post_participation', ['post_id' => $challenge->id, 'participant_id' => $user->id, 'is_completed' => false]);
        $this->assertDatabaseHas('user_point_category', ['user_id' => $user->id, 'category_id' => $challenge->category_id, 'total_point' => 0]);
    }

    public function test_unknown_tag_returns_null(): void
    {
        $this->assertNull($this->app->make(PostService::class)->getPostsByTag('tag-inexistant'));
    }

    public function test_tag_search_returns_the_posts_of_matching_tags(): void
    {
        $posts = $this->app->make(TagService::class)->searchTag('velo');

        $this->assertNotEmpty($posts);
    }
}
