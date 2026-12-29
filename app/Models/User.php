<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Laravel\Sanctum\HasApiTokens;
use Override;

/**
 * DAO Eloquent : table, champs assignables et relations uniquement. Les noms des relations sont
 * conservés tels quels : ils déterminent les clés du JSON renvoyé par l'API (contrat OpenAPI).
 *
 * @property int $id
 * @property string $username
 * @property string $email
 * @property string $password
 * @property string|null $image
 * @property string|null $birthdate
 * @property string|null $biography
 * @property string|null $position
 * @property bool $is_private
 * @property int $badge_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Reward|null $badge
 * @property-read Collection<int, UserTrophy> $userTrophy
 * @property-read Collection<int, UserPostParticipation> $userPostParticipation
 * @property-read Collection<int, UsersRelation> $follower
 * @property-read Collection<int, UsersRelation> $following
 */
final class User extends Authenticatable
{
    use HasApiTokens;
    /** @use HasFactory<UserFactory> */
    use HasFactory;
    use Notifiable;

    /** @var list<string> */
    protected $fillable = [
        'username',
        'email',
        'password',
        'image',
        'badge_id',
        'birthdate',
        'biography',
        'position',
        'is_private',
    ];

    /** @var list<string> */
    protected $hidden = ['password'];

    /** @return array<string, string> */
    #[Override]
    protected function casts(): array
    {
        return ['password' => 'hashed'];
    }

    /** @return BelongsTo<Reward, $this> */
    public function badge(): BelongsTo
    {
        return $this->belongsTo(Reward::class, 'badge_id');
    }

    /** @return HasMany<Post, $this> */
    public function post(): HasMany
    {
        return $this->hasMany(Post::class, 'author_id');
    }

    /** @return HasMany<UserPointCategory, $this> */
    public function userPointCategory(): HasMany
    {
        return $this->hasMany(UserPointCategory::class);
    }

    /** @return HasMany<UserTrophy, $this> */
    public function userTrophy(): HasMany
    {
        return $this->hasMany(UserTrophy::class, 'user_id');
    }

    /** @return HasMany<UsersRelation, $this> */
    public function following(): HasMany
    {
        return $this->hasMany(UsersRelation::class, 'follower_id');
    }

    /** @return HasMany<UsersRelation, $this> */
    public function follower(): HasMany
    {
        return $this->hasMany(UsersRelation::class, 'following_id');
    }

    /** @return HasMany<Like, $this> */
    public function like(): HasMany
    {
        return $this->hasMany(Like::class);
    }

    /** @return HasMany<Comment, $this> */
    public function comment(): HasMany
    {
        return $this->hasMany(Comment::class, 'author_id');
    }

    /** @return HasMany<UserPostParticipation, $this> */
    public function userPostParticipation(): HasMany
    {
        return $this->hasMany(UserPostParticipation::class, 'participant_id');
    }
}
