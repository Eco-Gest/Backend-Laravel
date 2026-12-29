<?php

declare(strict_types=1);

namespace App\Services\Contracts;

use App\Services\DTO\Output\CategoryOutput;
use App\Services\Exceptions\NotFoundException;

interface CategoryServiceInterface
{
    /** @return list<CategoryOutput> */
    public function all(): array;

    /** @throws NotFoundException */
    public function show(int $categoryId): CategoryOutput;
}
