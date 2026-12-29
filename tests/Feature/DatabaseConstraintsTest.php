<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Tests\Support\BuildsDomain;
use Tests\TestCase;

/** Contraintes d'unicité de la base (architecture §9.3) et nettoyage des doublons par la migration. */
final class DatabaseConstraintsTest extends TestCase
{
    use BuildsDomain;

    private const MIGRATION = 'database/migrations/2026_11_15_000000_add_unique_constraints.php';

    public function test_a_post_cannot_be_liked_twice_by_the_same_user(): void
    {
        $user = $this->createUser();
        $post = $this->createAction($user);
        $this->like($user, $post);

        $this->expectException(UniqueConstraintViolationException::class);
        $this->like($user, $post);
    }

    public function test_a_user_participates_once_in_a_post(): void
    {
        $user = $this->createUser();
        $post = $this->createChallenge($this->createUser());
        $this->participate($user, $post);

        $this->expectException(UniqueConstraintViolationException::class);
        $this->participate($user, $post);
    }

    public function test_points_are_counted_once_per_category(): void
    {
        $user = $this->createUser();
        $this->points($user, self::CATEGORY_MOBILITY);

        $this->expectException(UniqueConstraintViolationException::class);
        $this->points($user, self::CATEGORY_MOBILITY);
    }

    public function test_two_users_have_a_single_relation(): void
    {
        $follower = $this->createUser();
        $following = $this->createUser();
        $this->relate($follower, $following, 'blocked');

        $this->expectException(UniqueConstraintViolationException::class);
        $this->relate($follower, $following, 'pending');
    }

    public function test_tag_labels_are_unique(): void
    {
        $this->expectException(UniqueConstraintViolationException::class);
        DB::table('tags')->insert(['label' => 'velotaf']);
    }

    public function test_a_tag_is_attached_once_to_a_post(): void
    {
        $this->expectException(UniqueConstraintViolationException::class);
        DB::table('tag_post')->insert(['tag_id' => 1, 'post_id' => 1]);
    }

    public function test_an_email_has_a_single_reset_token(): void
    {
        DB::table('password_reset_tokens')->insert(['email' => 'a@example.com', 'token' => 'x']);

        $this->expectException(UniqueConstraintViolationException::class);
        DB::table('password_reset_tokens')->insert(['email' => 'a@example.com', 'token' => 'y']);
    }

    public function test_the_migration_merges_existing_duplicates(): void
    {
        $this->artisan('migrate:rollback', ['--path' => self::MIGRATION])->assertSuccessful();
        $user = $this->createUser();
        $other = $this->createUser();
        $post = $this->createChallenge($other);
        $this->participate($user, $post);
        $this->participate($user, $post, true);
        $this->points($user, self::CATEGORY_MOBILITY, 10, 100);
        $this->points($user, self::CATEGORY_MOBILITY, 5, 50);
        $this->relate($user, $other, 'pending');
        $this->relate($user, $other, 'blocked');
        $duplicateTag = (int) DB::table('tags')->insertGetId(['label' => 'velotaf']);
        DB::table('tag_post')->insert(['tag_id' => $duplicateTag, 'post_id' => $post->id]);
        DB::table('password_reset_tokens')->insert([
            ['email' => $user->email, 'token' => 'old', 'created_at' => now()->subHour()],
            ['email' => $user->email, 'token' => 'new', 'created_at' => now()],
        ]);

        $this->artisan('migrate', ['--path' => self::MIGRATION])->assertSuccessful();

        $this->assertSame([true], DB::table('user_post_participation')->where(['post_id' => $post->id, 'participant_id' => $user->id])->pluck('is_completed')->all());
        $points = DB::table('user_point_category')->where(['user_id' => $user->id, 'category_id' => self::CATEGORY_MOBILITY])->get();
        $this->assertCount(1, $points);
        $this->assertSame([15, 150], [(int) $points[0]->current_point, (int) $points[0]->total_point]);
        $this->assertSame(['blocked'], DB::table('users_relation')->where(['follower_id' => $user->id, 'following_id' => $other->id])->pluck('status')->all());
        $this->assertSame(1, DB::table('tags')->where('label', 'velotaf')->count());
        $this->assertDatabaseHas('tag_post', ['tag_id' => 1, 'post_id' => $post->id]);
        $this->assertSame(['new'], DB::table('password_reset_tokens')->where('email', $user->email)->pluck('token')->all());
    }
}
