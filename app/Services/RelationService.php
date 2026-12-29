<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\Contracts\RelationRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Services\Contracts\Gateways\NotifierInterface;
use App\Services\Contracts\RelationServiceInterface;
use App\Services\DTO\Output\RelationOutput;
use App\Services\Enums\RelationStatus;
use App\Services\Exceptions\BusinessRuleException;
use App\Services\Exceptions\NotFoundException;
use App\Services\Mappers\CommunityMapper;
use Override;

final class RelationService implements RelationServiceInterface
{
    public function __construct(
        private readonly RelationRepositoryInterface $relations,
        private readonly UserRepositoryInterface $users,
        private readonly NotifierInterface $notifier,
        private readonly CommunityMapper $mapper,
    ) {}

    #[Override]
    public function subscribe(int $actorId, int $userId): RelationOutput
    {
        $actor = $this->users->findById($actorId) ?? throw new NotFoundException();
        $statuses = [RelationStatus::Approved->value, RelationStatus::Pending->value];
        if ($this->relations->exists($actorId, $userId, $statuses)) {
            throw new BusinessRuleException('User subcription is already approved or is pending.');
        }
        if ($actorId === $userId) {
            throw new BusinessRuleException('Impossible to subscribe to yourself');
        }
        if ($this->relations->exists($actorId, $userId, [RelationStatus::Blocked->value])) {
            throw new BusinessRuleException('Unblock the user before subscribing.');
        }
        $followed = $this->users->findById($userId) ?? throw new NotFoundException();

        $status = $followed->is_private ? RelationStatus::Pending : RelationStatus::Approved;
        $relation = $this->relations->create($actorId, $userId, $status->value);
        $this->notifier->userSubscribed($followed, $relation, $actor);

        return $this->mapper->toRelationOutput($relation);
    }

    #[Override]
    public function unsubscribe(int $actorId, int $userId): void
    {
        if (! $this->relations->exists($actorId, $userId, [RelationStatus::Approved->value])) {
            throw new NotFoundException('Subscription not found.');
        }

        $this->relations->deleteMatching($actorId, $userId, RelationStatus::Approved->value);
    }

    #[Override]
    public function acceptRequest(int $actorId, int $userId): RelationOutput
    {
        $actor = $this->users->findById($actorId) ?? throw new NotFoundException();
        $relation = $this->relations->find($userId, $actorId, [RelationStatus::Pending->value]) ?? throw new NotFoundException();
        $follower = $this->users->findById($userId) ?? throw new NotFoundException();

        $relation->status = RelationStatus::Approved->value;
        $this->relations->save($relation);
        $this->notifier->userSubscribed($follower, $relation, $actor);

        return $this->mapper->toRelationOutput($relation);
    }

    #[Override]
    public function cancelRequest(int $actorId, int $userId): void
    {
        $this->relations->delete(
            $this->relations->find($actorId, $userId, [RelationStatus::Pending->value]) ?? throw new NotFoundException(),
        );
    }

    #[Override]
    public function declineRequest(int $actorId, int $userId): void
    {
        if (! $this->relations->exists($userId, $actorId, [RelationStatus::Pending->value])) {
            throw new NotFoundException('Subscription request not found.');
        }

        $this->relations->deleteMatching($userId, $actorId, RelationStatus::Pending->value);
    }

    #[Override]
    public function removeFollower(int $actorId, int $userId): void
    {
        $this->relations->delete(
            $this->relations->find($userId, $actorId, [RelationStatus::Approved->value]) ?? throw new NotFoundException(),
        );
    }

    #[Override]
    public function block(int $actorId, int $userId): void
    {
        if ($this->users->findById($userId) === null) {
            throw new NotFoundException();
        }

        $relation = $this->relations->find($actorId, $userId) ?? $this->relations->create($actorId, $userId, RelationStatus::Blocked->value);
        $reverse = $this->relations->find($userId, $actorId);
        if ($reverse !== null) {
            $this->relations->delete($reverse);
        }

        $relation->status = RelationStatus::Blocked->value;
        $this->relations->save($relation);
    }

    #[Override]
    public function unblock(int $actorId, int $userId): void
    {
        $this->relations->delete(
            $this->relations->find($actorId, $userId, [RelationStatus::Blocked->value]) ?? throw new NotFoundException(),
        );
    }
}
