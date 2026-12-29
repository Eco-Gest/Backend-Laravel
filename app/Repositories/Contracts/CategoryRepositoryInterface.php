<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\Category;

interface CategoryRepositoryInterface
{
    /** @return list<Category> */
    public function all(): array;

    public function findById(int $id): ?Category;
}
