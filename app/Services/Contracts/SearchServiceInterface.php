<?php

declare(strict_types=1);

namespace App\Services\Contracts;

use App\Services\DTO\Output\SearchOutput;

interface SearchServiceInterface
{
    public function search(int $viewerId, string $query): SearchOutput;
}
