<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Services\DTO\Output\TokenOutput;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Override;

/** @property-read TokenOutput $resource */
final class TokenResource extends JsonResource
{
    /** @return array<string, string> */
    #[Override]
    public function toArray(Request $request): array
    {
        return [
            'access_token' => $this->resource->accessToken,
            'token_type' => $this->resource->tokenType,
        ];
    }
}
