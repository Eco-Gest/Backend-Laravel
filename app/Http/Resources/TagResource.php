<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Services\DTO\Output\TagOutput;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Override;

/** @property-read TagOutput $resource */
final class TagResource extends JsonResource
{
    /** @return array<string, mixed> */
    #[Override]
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'label' => $this->resource->label,
            'created_at' => $this->resource->createdAt?->toJSON(),
            'updated_at' => $this->resource->updatedAt?->toJSON(),
        ];
    }
}
