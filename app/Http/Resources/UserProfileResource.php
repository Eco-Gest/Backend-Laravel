<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Services\DTO\Output\UserProfileOutput;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Override;

/**
 * Profil d'un utilisateur. Quand le contenu est masqué, les listes vides des trophées et participations
 * sont renvoyées sous les clés `userTrophy` et `userPostParticipation` (comportement historique).
 *
 * @property-read UserProfileOutput $resource
 */
final class UserProfileResource extends JsonResource
{
    /** @return array<string, mixed> */
    #[Override]
    public function toArray(Request $request): array
    {
        $profile = $this->resource;
        $trophiesKey = $profile->isRestricted ? 'userTrophy' : 'user_trophy';
        $participationsKey = $profile->isRestricted ? 'userPostParticipation' : 'user_post_participation';

        return [
            ...(new UserResource($profile->user))->toArray($request),
            'total_point' => $profile->totalPoint,
            $trophiesKey => TrophyResource::collection($profile->trophies),
            $participationsKey => ParticipationResource::collection($profile->participations),
            'follower' => RelationResource::collection($profile->followers),
            'following' => RelationResource::collection($profile->followings),
        ];
    }
}
