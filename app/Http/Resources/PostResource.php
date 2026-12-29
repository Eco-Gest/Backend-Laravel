<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Services\DTO\Output\PostOutput;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Override;

/** @property-read PostOutput $resource */
final class PostResource extends JsonResource
{
    /** @return array<string, mixed> */
    #[Override]
    public function toArray(Request $request): array
    {
        $post = $this->resource;

        return [
            'id' => $post->id,
            'category_id' => $post->categoryId,
            'author_id' => $post->authorId,
            'title' => $post->title,
            'description' => $post->description,
            'image' => $post->image,
            'position' => $post->position,
            'type' => $post->type,
            'level' => $post->level,
            'start_date' => $post->startDate,
            'end_date' => $post->endDate,
            'created_at' => $post->createdAt?->toJSON(),
            'updated_at' => $post->updatedAt?->toJSON(),
        ];
    }
}
