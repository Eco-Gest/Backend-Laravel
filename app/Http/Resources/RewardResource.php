<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Services\DTO\Output\RewardOutput;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Override;

/** @property-read RewardOutput $resource */
final class RewardResource extends JsonResource
{
    /** @return array<string, mixed> */
    #[Override]
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'title' => $this->resource->title,
            'image' => $this->resource->image,
            'type' => $this->resource->type,
            'point' => $this->resource->point,
            'created_at' => $this->resource->createdAt?->toJSON(),
            'updated_at' => $this->resource->updatedAt?->toJSON(),
        ];
    }
}
