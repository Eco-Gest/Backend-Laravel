<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Services\DTO\Output\PostDetailsOutput;
use App\Services\DTO\Output\TagOutput;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Override;

/** Publication avec ses relations (fil, détail, listes, recherche). @property-read PostDetailsOutput $resource */
final class PostDetailsResource extends JsonResource
{
    /** @return array<string, mixed> */
    #[Override]
    public function toArray(Request $request): array
    {
        $details = $this->resource;

        return [
            ...(new PostResource($details->post))->toArray($request),
            'category' => $details->category === null ? null : new CategoryResource($details->category),
            'tags' => $this->when($details->tags !== null, fn(): array => array_map(
                static fn(TagOutput $tag): array => ['id' => $tag->id, 'label' => $tag->label],
                $details->tags ?? [],
            )),
            'like' => LikeResource::collection($details->likes),
            'comment' => CommentResource::collection($details->comments),
            'user' => $details->author === null ? null : new UserResource($details->author),
            'user_post_participation' => ParticipationResource::collection($details->participations),
        ];
    }
}
