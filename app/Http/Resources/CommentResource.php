<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Services\DTO\Output\CommentOutput;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Override;

/** Commentaire ; son auteur (`users`) seulement s'il est renvoyé. @property-read CommentOutput $resource */
final class CommentResource extends JsonResource
{
    /** @return array<string, mixed> */
    #[Override]
    public function toArray(Request $request): array
    {
        $comment = $this->resource;

        return [
            'id' => $comment->id,
            'post_id' => $comment->postId,
            'author_id' => $comment->authorId,
            'content' => $comment->content,
            'created_at' => $comment->createdAt?->toJSON(),
            'updated_at' => $comment->updatedAt?->toJSON(),
            'users' => $this->when($comment->author !== null, fn(): UserResource => new UserResource($comment->author)),
        ];
    }
}
