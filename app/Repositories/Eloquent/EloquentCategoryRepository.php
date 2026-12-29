<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Models\Category;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use Override;

final class EloquentCategoryRepository implements CategoryRepositoryInterface
{
    #[Override]
    public function all(): array
    {
        return array_values(Category::query()->get()->all());
    }

    #[Override]
    public function findById(int $id): ?Category
    {
        return Category::query()->find($id);
    }
}
