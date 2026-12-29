<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Services\DTO\Output\CategoryPointsOutput;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Override;

/** @property-read CategoryPointsOutput $resource */
final class CategoryPointsResource extends JsonResource
{
    /** @return array<string, mixed> */
    #[Override]
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'user_id' => $this->resource->userId,
            'category_id' => $this->resource->categoryId,
            'current_point' => $this->resource->currentPoint,
            'total_point' => $this->resource->totalPoint,
            'created_at' => $this->resource->createdAt?->toJSON(),
            'updated_at' => $this->resource->updatedAt?->toJSON(),
        ];
    }
}
