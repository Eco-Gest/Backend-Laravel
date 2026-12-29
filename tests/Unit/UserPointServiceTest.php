<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\UserPointCategory;
use App\Models\UserTrophy;
use App\Services\UserPointService;
use Tests\Support\BuildsDomain;
use Tests\TestCase;

final class UserPointServiceTest extends TestCase
{
    use BuildsDomain;

    private UserPointService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = $this->app->make(UserPointService::class);
    }

    public function test_an_easy_action_is_worth_10_points(): void
    {
        $user = $this->createUser();

        $this->service->updateUserCurrentPointCategory($this->createAction($user, ['level' => 'easy']), null);

        $this->assertSame(10, $this->pointsOf($user->id)->total_point);
    }

    public function test_a_challenge_is_worth_its_level_times_its_number_of_days(): void
    {
        $user = $this->createUser();
        $challenge = $this->createChallenge($user, ['level' => 'medium', 'start_date' => '2026-03-01', 'end_date' => '2026-03-07']);

        $this->service->updateUserCurrentPointCategory($challenge, null);

        $this->assertSame(140, $this->pointsOf($user->id)->total_point);
    }

    public function test_each_250_points_in_a_category_grant_a_trophy(): void
    {
        $user = $this->createUser();
        $this->points($user, self::CATEGORY_MOBILITY, 200, 200);
        $challenge = $this->createChallenge($user, ['level' => 'hard', 'start_date' => '2026-03-01', 'end_date' => '2026-03-10']);

        $this->service->updateUserCurrentPointCategory($challenge, null);

        // 200 + 30 × 10 = 500 → 2 trophées, 0 point restant
        $points = $this->pointsOf($user->id);
        $this->assertSame(500, $points->total_point);
        $this->assertSame(0, $points->current_point);
        $this->assertSame(2, UserTrophy::query()->where('user_id', $user->id)->count());
    }

    public function test_the_badge_matches_the_total_of_points(): void
    {
        $user = $this->createUser();
        $this->points($user, self::CATEGORY_MOBILITY, 0, 800);
        $this->points($user, self::CATEGORY_FOOD, 0, 300);

        $this->service->setNewBadge($user);

        $this->assertSame('Tige Engagée', $user->fresh()?->badge?->title);
        $this->assertSame(1100, $this->service->userTotalPoints($user->id));
    }

    public function test_raising_the_level_of_an_action_adds_the_difference(): void
    {
        $user = $this->createUser();
        $post = $this->createAction($user, ['level' => 'easy']);
        $points = $this->points($user, self::CATEGORY_MOBILITY, 10, 10);

        $this->service->updateUserCurrentPointCategoryPostUpdated($post, ['level' => 'hard', 'category_id' => self::CATEGORY_MOBILITY], $points);

        $this->assertSame(30, $points->fresh()?->current_point);
    }

    public function test_an_unchanged_action_keeps_its_points(): void
    {
        $user = $this->createUser();
        $post = $this->createAction($user, ['level' => 'easy']);
        $points = $this->points($user, self::CATEGORY_MOBILITY, 10, 10);

        $this->service->updateUserCurrentPointCategoryPostUpdated($post, ['level' => 'easy', 'category_id' => self::CATEGORY_MOBILITY], $points);

        $this->assertSame(10, $points->fresh()?->current_point);
    }

    private function pointsOf(int $userId): UserPointCategory
    {
        return UserPointCategory::query()
            ->where(['user_id' => $userId, 'category_id' => self::CATEGORY_MOBILITY])
            ->firstOrFail();
    }
}
