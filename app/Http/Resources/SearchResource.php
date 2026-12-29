<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Services\DTO\Output\SearchOutput;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Override;

/** @property-read SearchOutput $resource */
final class SearchResource extends JsonResource
{
    /** @return array<string, mixed> */
    #[Override]
    public function toArray(Request $request): array
    {
        return [
            'users' => UserResource::collection($this->resource->users),
            'posts' => PostDetailsResource::collection($this->resource->posts),
        ];
    }
}
