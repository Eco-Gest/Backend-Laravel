<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\Contracts\TrophyRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Services\Contracts\AccessPolicyInterface;
use App\Services\Contracts\TrophyServiceInterface;
use App\Services\DTO\Output\TrophyOutput;
use App\Services\Exceptions\BusinessRuleException;
use App\Services\Exceptions\NotFoundException;
use App\Services\Mappers\CommunityMapper;
use Override;

/** Lecture des trophées ; ils ne sont attribués que par le calcul des points (écart E-08). */
final class TrophyService implements TrophyServiceInterface
{
    public function __construct(
        private readonly TrophyRepositoryInterface $trophies,
        private readonly UserRepositoryInterface $users,
        private readonly AccessPolicyInterface $access,
        private readonly CommunityMapper $mapper,
    ) {}

    #[Override]
    public function trophiesOf(int $viewerId, int $userId): array
    {
        $this->ensureCanSeeTrophies($viewerId, $userId);

        return array_map($this->mapper->toTrophyOutput(...), $this->trophies->forUserWithCategory($userId));
    }

    #[Override]
    public function trophyInCategory(int $viewerId, int $userId, int $categoryId): TrophyOutput
    {
        $this->ensureCanSeeTrophies($viewerId, $userId);

        return $this->mapper->toTrophyOutput(
            $this->trophies->findForCategory($userId, $categoryId) ?? throw new NotFoundException('Trophy not found.'),
        );
    }

    /** @throws NotFoundException|BusinessRuleException */
    private function ensureCanSeeTrophies(int $viewerId, int $userId): void
    {
        $owner = $this->users->findById($userId) ?? throw new NotFoundException();
        $this->access->ensureCanSeePrivateContent($viewerId, $owner);
    }
}
