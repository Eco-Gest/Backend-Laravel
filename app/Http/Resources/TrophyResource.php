<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Services\DTO\Output\TrophyOutput;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Override;

/** Trophée ; sa catégorie (`categories`) seulement si elle est renvoyée. @property-read TrophyOutput $resource */
final class TrophyResource extends JsonResource
{
    /** @return array<string, mixed> */
    #[Override]
    public function toArray(Request $request): array
    {
        $trophy = $this->resource;

        return [
            'id' => $trophy->id,
            'user_id' => $trophy->userId,
            'category_id' => $trophy->categoryId,
            'created_at' => $trophy->createdAt?->toJSON(),
            'updated_at' => $trophy->updatedAt?->toJSON(),
            'categories' => $this->when($trophy->category !== null, fn(): CategoryResource => new CategoryResource($trophy->category)),
        ];
    }
}
