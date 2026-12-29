<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Services\DTO\Output\RelationOutput;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Override;

/** Abonnement ou blocage ; les utilisateurs seulement s'ils sont renvoyés. @property-read RelationOutput $resource */
final class RelationResource extends JsonResource
{
    /** @return array<string, mixed> */
    #[Override]
    public function toArray(Request $request): array
    {
        $relation = $this->resource;

        return [
            'id' => $relation->id,
            'follower_id' => $relation->followerId,
            'following_id' => $relation->followingId,
            'status' => $relation->status,
            'created_at' => $relation->createdAt?->toJSON(),
            'updated_at' => $relation->updatedAt?->toJSON(),
            'follower' => $this->when($relation->follower !== null, fn(): UserResource => new UserResource($relation->follower)),
            'following' => $this->when($relation->following !== null, fn(): UserResource => new UserResource($relation->following)),
        ];
    }
}
