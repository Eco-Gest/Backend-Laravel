<?php

declare(strict_types=1);

namespace Tests\Support;

use App\Models\Comment;
use App\Models\Like;
use App\Models\Post;
use App\Models\User;
use App\Models\UserPointCategory;
use App\Models\UserPostParticipation;
use App\Models\UsersRelation;
use App\Models\UserTrophy;
use Illuminate\Support\Str;
use Laravel\Sanctum\Sanctum;

/**
 * Construction des données métier des tests.
 * Les seeders fournissent les données de référence : récompenses (1 à 5 = badges, 6 = trophée à 250 points),
 * catégories (1 à 9), tags (dont « velotaf ») et deux utilisateurs (1 et 2).
 */
trait BuildsDomain
{
    protected const PASSWORD = 'Demo!12345';

    protected const CATEGORY_MOBILITY = 1;

    protected const CATEGORY_FOOD = 2;

    /** @param array<string, mixed> $attributes */
    protected function createUser(array $attributes = []): User
    {
        $suffix = Str::lower(Str::random(8));

        return User::factory()->create(array_merge([
            'username' => 'user_' . $suffix,
            'email' => 'user_' . $suffix . '@example.com',
            'password' => self::PASSWORD,
        ], $attributes));
    }

    protected function createPrivateUser(): User
    {
        return $this->createUser(['is_private' => true]);
    }

    protected function actingAsUser(User $user): User
    {
        Sanctum::actingAs($user);

        return $user;
    }

    /** @param array<string, mixed> $attributes */
    protected function createAction(User $author, array $attributes = []): Post
    {
        return Post::query()->create(array_merge([
            'category_id' => self::CATEGORY_MOBILITY,
            'author_id' => $author->id,
            'title' => 'Vélo au travail',
            'description' => 'Trajet domicile-travail à vélo',
            'type' => 'action',
            'level' => 'easy',
        ], $attributes));
    }

    /** @param array<string, mixed> $attributes */
    protected function createChallenge(User $author, array $attributes = []): Post
    {
        return Post::query()->create(array_merge([
            'category_id' => self::CATEGORY_MOBILITY,
            'author_id' => $author->id,
            'title' => 'Une semaine sans voiture',
            'description' => 'Aucun trajet en voiture pendant 7 jours',
            'type' => 'challenge',
            'level' => 'medium',
            'start_date' => now()->subDays(2)->toDateString(),
            'end_date' => now()->addDays(4)->toDateString(),
        ], $attributes));
    }

    protected function participate(User $user, Post $post, bool $completed = false): UserPostParticipation
    {
        return UserPostParticipation::query()->create([
            'participant_id' => $user->id,
            'post_id' => $post->id,
            'is_completed' => $completed,
        ]);
    }

    protected function relate(User $follower, User $following, string $status = 'approved'): UsersRelation
    {
        return UsersRelation::query()->create([
            'follower_id' => $follower->id,
            'following_id' => $following->id,
            'status' => $status,
        ]);
    }

    protected function like(User $user, Post $post): Like
    {
        return Like::query()->create(['user_id' => $user->id, 'post_id' => $post->id]);
    }

    protected function comment(User $author, Post $post, string $content = 'Bravo !'): Comment
    {
        return Comment::query()->create(['author_id' => $author->id, 'post_id' => $post->id, 'content' => $content]);
    }

    protected function points(User $user, int $categoryId, int $current = 0, int $total = 0): UserPointCategory
    {
        return UserPointCategory::query()->create([
            'user_id' => $user->id,
            'category_id' => $categoryId,
            'current_point' => $current,
            'total_point' => $total,
        ]);
    }

    protected function trophy(User $user, int $categoryId): UserTrophy
    {
        return UserTrophy::query()->create(['user_id' => $user->id, 'category_id' => $categoryId]);
    }
}
