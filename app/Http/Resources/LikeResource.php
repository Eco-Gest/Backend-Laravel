<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Services\DTO\Output\LikeOutput;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Override;

/** @property-read LikeOutput $resource */
final class LikeResource extends JsonResource
{
    /** @return array<string, mixed> */
    #[Override]
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'post_id' => $this->resource->postId,
            'user_id' => $this->resource->userId,
            'created_at' => $this->resource->createdAt?->toJSON(),
            'updated_at' => $this->resource->updatedAt?->toJSON(),
        ];
    }
}
