<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\UserPointCategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * DAO Eloquent : table, champs assignables et relations uniquement. Les noms des relations sont
 * conservés tels quels : ils déterminent les clés du JSON renvoyé par l'API (contrat OpenAPI).
 *
 * @property int $id
 * @property int $user_id
 * @property int $category_id
 * @property int $current_point
 * @property int $total_point
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
final class UserPointCategory extends Model
{
    /** @use HasFactory<UserPointCategoryFactory> */
    use HasFactory;

    /** @var string */
    protected $table = 'user_point_category';

    /** @var list<string> */
    protected $fillable = ['user_id', 'category_id', 'current_point', 'total_point'];

    /** @return BelongsTo<User, $this> */
    public function users(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** @return BelongsTo<Category, $this> */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
