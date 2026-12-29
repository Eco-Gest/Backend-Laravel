<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * DAO Eloquent : table, champs assignables et relations uniquement. Les noms des relations sont
 * conservés tels quels : ils déterminent les clés du JSON renvoyé par l'API (contrat OpenAPI).
 *
 * @property int $id
 * @property int $post_id
 * @property int|null $author_id
 * @property string $content
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read User|null $users
 */
final class Comment extends Model
{
    /** @var list<string> */
    protected $fillable = ['author_id', 'post_id', 'content'];

    /** @return BelongsTo<User, $this> */
    public function users(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /** @return BelongsTo<Post, $this> */
    public function posts(): BelongsTo
    {
        return $this->belongsTo(Post::class, 'post_id');
    }
}
