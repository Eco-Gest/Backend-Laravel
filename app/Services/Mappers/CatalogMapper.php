<?php

declare(strict_types=1);

namespace App\Services\Mappers;

use App\Models\Category;
use App\Models\Tag;
use App\Services\DTO\Output\CategoryOutput;
use App\Services\DTO\Output\TagOutput;

/** DAO → DTO de sortie des données de référence : catégories et tags. */
final class CatalogMapper
{
    public function toCategoryOutput(Category $category): CategoryOutput
    {
        return new CategoryOutput(
            id: $category->id,
            title: $category->title,
            image: $category->image,
            createdAt: $category->created_at?->toImmutable(),
            updatedAt: $category->updated_at?->toImmutable(),
        );
    }

    public function toTagOutput(Tag $tag): TagOutput
    {
        return new TagOutput(
            id: $tag->id,
            label: $tag->label,
            createdAt: $tag->created_at?->toImmutable(),
            updatedAt: $tag->updated_at?->toImmutable(),
        );
    }
}
