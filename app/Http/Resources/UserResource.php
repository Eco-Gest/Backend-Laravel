<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Services\DTO\Output\UserOutput;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Override;

/** Utilisateur, sans mot de passe ; `badge` seulement s'il est renvoyé. @property-read UserOutput $resource */
final class UserResource extends JsonResource
{
    /** @return array<string, mixed> */
    #[Override]
    public function toArray(Request $request): array
    {
        $user = $this->resource;

        return [
            'id' => $user->id,
            'username' => $user->username,
            'email' => $user->email,
            'image' => $user->image,
            'birthdate' => $user->birthdate,
            'biography' => $user->biography,
            'position' => $user->position,
            'is_private' => $user->isPrivate,
            'badge_id' => $user->badgeId,
            'created_at' => $user->createdAt?->toJSON(),
            'updated_at' => $user->updatedAt?->toJSON(),
            'badge' => $this->when($user->badge !== null, fn(): RewardResource => new RewardResource($user->badge)),
        ];
    }
}
