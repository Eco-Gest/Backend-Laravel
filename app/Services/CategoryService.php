<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Services\Contracts\CategoryServiceInterface;
use App\Services\DTO\Output\CategoryOutput;
use App\Services\Exceptions\NotFoundException;
use App\Services\Mappers\CatalogMapper;
use Override;

final class CategoryService implements CategoryServiceInterface
{
    public function __construct(
        private readonly CategoryRepositoryInterface $categories,
        private readonly CatalogMapper $mapper,
    ) {}

    #[Override]
    public function all(): array
    {
        return array_map($this->mapper->toCategoryOutput(...), $this->categories->all());
    }

    #[Override]
    public function show(int $categoryId): CategoryOutput
    {
        return $this->mapper->toCategoryOutput($this->categories->findById($categoryId) ?? throw new NotFoundException());
    }
}
