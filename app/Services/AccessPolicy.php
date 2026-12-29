<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;
use App\Repositories\Contracts\RelationRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Services\Contracts\AccessPolicyInterface;
use App\Services\Enums\RelationStatus;
use App\Services\Exceptions\BusinessRuleException;
use App\Services\Exceptions\ForbiddenException;
use App\Services\Exceptions\NotFoundException;
use Override;

final class AccessPolicy implements AccessPolicyInterface
{
    public function __construct(
        private readonly UserRepositoryInterface $users,
        private readonly RelationRepositoryInterface $relations,
    ) {}

    #[Override]
    public function canAccess(int $viewerId, ?int $ownerId): bool
    {
        if ($ownerId === null) {
            return true;
        }

        $owner = $this->users->findById($ownerId) ?? throw new NotFoundException();
        if ($this->relations->exists($ownerId, $viewerId, [RelationStatus::Blocked->value])) {
            return false;
        }

        return ! $this->isHiddenPrivateAccount($viewerId, $owner);
    }

    #[Override]
    public function isUnblocked(int $viewerId, ?int $ownerId): bool
    {
        return $ownerId === null || ! $this->relations->exists($viewerId, $ownerId, [RelationStatus::Blocked->value]);
    }

    #[Override]
    public function canView(int $viewerId, ?int $ownerId): bool
    {
        return $this->canAccess($viewerId, $ownerId) && $this->isUnblocked($viewerId, $ownerId);
    }

    #[Override]
    public function ensureCanView(int $viewerId, ?int $ownerId): void
    {
        if (! $this->canView($viewerId, $ownerId)) {
            throw new ForbiddenException();
        }
    }

    #[Override]
    public function ensureIsOwner(int $actorId, ?int $ownerId): void
    {
        if ($ownerId !== $actorId) {
            throw new ForbiddenException();
        }
    }

    #[Override]
    public function ensureCanSeePrivateContent(int $viewerId, User $owner): void
    {
        if ($this->isHiddenPrivateAccount($viewerId, $owner)) {
            throw new BusinessRuleException('User private');
        }
    }

    private function isHiddenPrivateAccount(int $viewerId, User $owner): bool
    {
        return (bool) $owner->is_private
            && $owner->id !== $viewerId
            && ! $this->relations->exists($viewerId, $owner->id, [RelationStatus::Approved->value]);
    }
}
