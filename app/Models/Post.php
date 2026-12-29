<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * DAO Eloquent : table, champs assignables et relations uniquement. Les noms des relations sont
 * conservés tels quels : ils déterminent les clés du JSON renvoyé par l'API (contrat OpenAPI).
 *
 * @property int $id
 * @property int $category_id
 * @property int|null $author_id
 * @property string|null $title
 * @property string|null $description
 * @property string|null $image
 * @property string|null $position
 * @property string $type
 * @property string $level
 * @property string|null $start_date
 * @property string|null $end_date
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read User|null $user
 * @property-read Category|null $category
 * @property-read Collection<int, Like> $like
 * @property-read Collection<int, Comment> $comment
 * @property-read Collection<int, UserPostParticipation> $userPostParticipation
 * @property-read Collection<int, Tag> $tags
 */
final class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasFactory;

    /** @var list<string> */
    protected $fillable = [
        'category_id',
        'author_id',
        'title',
        'description',
        'image',
        'position',
        'type',
        'level',
        'start_date',
        'end_date',
    ];

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /** @return BelongsTo<Category, $this> */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    /** @return HasMany<Like, $this> */
    public function like(): HasMany
    {
        return $this->hasMany(Like::class);
    }

    /** @return HasMany<Comment, $this> */
    public function comment(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    /** @return HasMany<UserPostParticipation, $this> */
    public function userPostParticipation(): HasMany
    {
        return $this->hasMany(UserPostParticipation::class);
    }

    /** @return BelongsToMany<Tag, $this> */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'tag_post', 'post_id', 'tag_id');
    }
}
