<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\TagPostFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * DAO Eloquent : table, champs assignables et relations uniquement. Les noms des relations sont
 * conservés tels quels : ils déterminent les clés du JSON renvoyé par l'API (contrat OpenAPI).
 *
 * @property int $id
 * @property int $tag_id
 * @property int $post_id
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property-read Post|null $posts
 */
final class TagPost extends Model
{
    /** @use HasFactory<TagPostFactory> */
    use HasFactory;

    /** @var string */
    protected $table = 'tag_post';

    /** @var list<string> */
    protected $fillable = ['tag_id', 'post_id'];

    /** @return BelongsTo<Tag, $this> */
    public function tags(): BelongsTo
    {
        return $this->belongsTo(Tag::class, 'tag_id');
    }

    /** @return BelongsTo<Post, $this> */
    public function posts(): BelongsTo
    {
        return $this->belongsTo(Post::class, 'post_id');
    }
}
