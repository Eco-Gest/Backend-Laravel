<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Like;
use App\Models\Post;
use App\Models\Reward;
use App\Models\Tag;
use App\Models\TagPost;
use App\Models\User;
use App\Models\UserPointCategory;
use App\Models\UserPostParticipation;
use App\Models\UsersRelation;
use App\Models\UserTrophy;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Tests\TestCase;

final class ModelsTest extends TestCase
{
    /** @return iterable<string, array{class-string, string, class-string}> */
    public static function relations(): iterable
    {
        yield 'category posts' => [Category::class, 'posts', HasMany::class];
        yield 'category points' => [Category::class, 'userPointCategory', HasMany::class];
        yield 'category trophies' => [Category::class, 'userTrophy', HasMany::class];
        yield 'comment author' => [Comment::class, 'users', BelongsTo::class];
        yield 'comment post' => [Comment::class, 'posts', BelongsTo::class];
        yield 'like user' => [Like::class, 'users', BelongsTo::class];
        yield 'like post' => [Like::class, 'posts', BelongsTo::class];
        yield 'post author' => [Post::class, 'user', BelongsTo::class];
        yield 'post category' => [Post::class, 'category', BelongsTo::class];
        yield 'post likes' => [Post::class, 'like', HasMany::class];
        yield 'post comments' => [Post::class, 'comment', HasMany::class];
        yield 'post participations' => [Post::class, 'userPostParticipation', HasMany::class];
        yield 'post tags' => [Post::class, 'tags', BelongsToMany::class];
        yield 'reward users' => [Reward::class, 'users', HasMany::class];
        yield 'tag posts' => [Tag::class, 'tag_post', HasMany::class];
        yield 'tag_post tag' => [TagPost::class, 'tags', BelongsTo::class];
        yield 'tag_post post' => [TagPost::class, 'posts', BelongsTo::class];
        yield 'user badge' => [User::class, 'badge', BelongsTo::class];
        yield 'user posts' => [User::class, 'post', HasMany::class];
        yield 'user points' => [User::class, 'userPointCategory', HasMany::class];
        yield 'user trophies' => [User::class, 'userTrophy', HasMany::class];
        yield 'user following' => [User::class, 'following', HasMany::class];
        yield 'user followers' => [User::class, 'follower', HasMany::class];
        yield 'user likes' => [User::class, 'like', HasMany::class];
        yield 'user comments' => [User::class, 'comment', HasMany::class];
        yield 'user participations' => [User::class, 'userPostParticipation', HasMany::class];
        yield 'points user' => [UserPointCategory::class, 'users', BelongsTo::class];
        yield 'points category' => [UserPointCategory::class, 'category', BelongsTo::class];
        yield 'participation user' => [UserPostParticipation::class, 'users', BelongsTo::class];
        yield 'participation post' => [UserPostParticipation::class, 'posts', BelongsTo::class];
        yield 'relation follower' => [UsersRelation::class, 'follower', BelongsTo::class];
        yield 'relation following' => [UsersRelation::class, 'following', BelongsTo::class];
        yield 'trophy user' => [UserTrophy::class, 'users', BelongsTo::class];
        yield 'trophy category' => [UserTrophy::class, 'categories', BelongsTo::class];
    }

    /**
     * @param class-string $model
     * @param class-string $relationType
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('relations')]
    public function test_relations_are_declared(string $model, string $relation, string $relationType): void
    {
        $this->assertInstanceOf($relationType, (new $model())->{$relation}());
    }
}
