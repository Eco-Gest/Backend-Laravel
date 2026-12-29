<?php

declare(strict_types=1);

namespace App\Models;

use Database\Factories\RewardFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

/**
 * DAO Eloquent : table, champs assignables et relations uniquement. Les noms des relations sont
 * conservés tels quels : ils déterminent les clés du JSON renvoyé par l'API (contrat OpenAPI).
 *
 * @property int $id
 * @property string|null $title
 * @property string|null $image
 * @property string $type
 * @property int $point
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
final class Reward extends Model
{
    /** @use HasFactory<RewardFactory> */
    use HasFactory;

    /** @var list<string> */
    protected $fillable = ['title', 'image', 'type', 'point'];

    /** @return HasMany<User, $this> */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
