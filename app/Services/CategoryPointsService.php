<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\Contracts\PointRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Services\Contracts\AccessPolicyInterface;
use App\Services\Contracts\CategoryPointsServiceInterface;
use App\Services\DTO\Output\CategoryPointsOutput;
use App\Services\Exceptions\BusinessRuleException;
use App\Services\Exceptions\NotFoundException;
use App\Services\Mappers\CommunityMapper;
use Override;

final class CategoryPointsService implements CategoryPointsServiceInterface
{
    public function __construct(
        private readonly PointRepositoryInterface $points,
        private readonly UserRepositoryInterface $users,
        private readonly AccessPolicyInterface $access,
        private readonly CommunityMapper $mapper,
    ) {}

    #[Override]
    public function pointsOf(int $viewerId, int $userId): array
    {
        $this->ensureCanSeePoints($viewerId, $userId);

        return array_map($this->mapper->toPointsOutput(...), $this->points->forUser($userId));
    }

    #[Override]
    public function pointsInCategory(int $viewerId, int $userId, int $categoryId): CategoryPointsOutput
    {
        $this->ensureCanSeePoints($viewerId, $userId);
        $points = $this->points->find($userId, $categoryId)
            ?? throw new NotFoundException('User point category not found.');

        return $this->mapper->toPointsOutput($points);
    }

    /** @throws NotFoundException|BusinessRuleException */
    private function ensureCanSeePoints(int $viewerId, int $userId): void
    {
        $owner = $this->users->findById($userId) ?? throw new NotFoundException();
        $this->access->ensureCanSeePrivateContent($viewerId, $owner);
    }
}
