<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use App\Repositories\Contracts\PostRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Services\Contracts\AccessPolicyInterface;
use App\Services\Contracts\Gateways\TransactionManagerInterface;
use App\Services\Contracts\UserPointServiceInterface;
use App\Services\Contracts\UserServiceInterface;
use App\Services\DTO\Input\UpdateProfileInput;
use App\Services\DTO\Output\UserOutput;
use App\Services\DTO\Output\UserProfileOutput;
use App\Services\Exceptions\NotFoundException;
use App\Services\Mappers\CommunityMapper;
use App\Services\Mappers\PostMapper;
use App\Services\Mappers\UserMapper;
use Override;

/**
 * Le profil agrège trophées, participations et relations.
 *
 * Le constructeur reçoit une dépendance par paramètre (10 au plus, conventions §6).
 *
 * @SuppressWarnings("PHPMD.CouplingBetweenObjects")
 * @SuppressWarnings("PHPMD.ExcessiveParameterList")
 */
final class UserService implements UserServiceInterface
{
    public function __construct(
        private readonly UserRepositoryInterface $users,
        private readonly PostRepositoryInterface $posts,
        private readonly UserPointServiceInterface $points,
        private readonly AccessPolicyInterface $access,
        private readonly TransactionManagerInterface $transaction,
        private readonly UserMapper $userMapper,
        private readonly PostMapper $postMapper,
        private readonly CommunityMapper $communityMapper,
    ) {}

    #[Override]
    public function myProfile(int $actorId): UserProfileOutput
    {
        return $this->fullProfile($this->users->findProfile($actorId) ?? throw new NotFoundException());
    }

    #[Override]
    public function profile(int $viewerId, int $userId): UserProfileOutput
    {
        $user = $this->users->findProfile($userId) ?? throw new NotFoundException();
        if (! $this->access->canAccess($viewerId, $user->id)) {
            return $this->restrictedProfile($user, []);
        }
        if (! $this->access->isUnblocked($viewerId, $user->id)) {
            return $this->restrictedProfile($user, $this->followersOf($user));
        }

        return $this->fullProfile($user);
    }

    #[Override]
    public function updateProfile(UpdateProfileInput $input): UserOutput
    {
        $user = $this->users->findById($input->actorId) ?? throw new NotFoundException();

        return $this->userMapper->toOutput($this->users->update($user, $input->attributes));
    }

    #[Override]
    public function deleteAccount(int $actorId): void
    {
        $user = $this->users->findById($actorId) ?? throw new NotFoundException();

        $this->transaction->run(function () use ($user): void {
            $this->posts->deleteActionsOfAuthor($user->id);
            $this->users->delete($user);
        });
    }

    private function fullProfile(User $user): UserProfileOutput
    {
        return new UserProfileOutput(
            user: $this->userMapper->toOutput($user),
            totalPoint: $this->points->userTotalPoints($user->id),
            trophies: array_values($user->userTrophy->map($this->communityMapper->toTrophyOutput(...))->all()),
            participations: array_values($user->userPostParticipation->map($this->postMapper->toParticipationOutput(...))->all()),
            followers: $this->followersOf($user),
            followings: array_values($user->following->map($this->communityMapper->toRelationOutput(...))->all()),
            isRestricted: false,
        );
    }

    /** @param list<\App\Services\DTO\Output\RelationOutput> $followers */
    private function restrictedProfile(User $user, array $followers): UserProfileOutput
    {
        return new UserProfileOutput(
            user: $this->userMapper->toOutput($user),
            totalPoint: $this->points->userTotalPoints($user->id),
            trophies: [],
            participations: [],
            followers: $followers,
            followings: [],
            isRestricted: true,
        );
    }

    /** @return list<\App\Services\DTO\Output\RelationOutput> */
    private function followersOf(User $user): array
    {
        return array_values($user->follower->map($this->communityMapper->toRelationOutput(...))->all());
    }
}
