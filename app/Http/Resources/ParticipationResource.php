<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Services\DTO\Output\ParticipationOutput;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Override;

/** Participation ; l'utilisateur (`users`) et la publication (`posts`) seulement s'ils sont renvoyés. @property-read ParticipationOutput $resource */
final class ParticipationResource extends JsonResource
{
    /** @return array<string, mixed> */
    #[Override]
    public function toArray(Request $request): array
    {
        $participation = $this->resource;

        return [
            'id' => $participation->id,
            'participant_id' => $participation->participantId,
            'post_id' => $participation->postId,
            'is_completed' => $participation->isCompleted,
            'created_at' => $participation->createdAt?->toJSON(),
            'updated_at' => $participation->updatedAt?->toJSON(),
            'users' => $this->when($participation->user !== null, fn(): UserResource => new UserResource($participation->user)),
            'posts' => $this->when($participation->post !== null, fn(): PostResource => new PostResource($participation->post)),
        ];
    }
}
