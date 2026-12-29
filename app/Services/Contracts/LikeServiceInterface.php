<?php

declare(strict_types=1);

namespace App\Services\Contracts;

use App\Services\DTO\Output\LikeOutput;
use App\Services\Exceptions\BusinessRuleException;
use App\Services\Exceptions\NotFoundException;

interface LikeServiceInterface
{
    /** @throws NotFoundException|BusinessRuleException */
    public function like(int $actorId, int $postId): LikeOutput;

    /** @throws NotFoundException|BusinessRuleException */
    public function unlike(int $actorId, int $postId): void;
}
