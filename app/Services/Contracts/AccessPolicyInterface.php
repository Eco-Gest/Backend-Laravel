<?php

declare(strict_types=1);

namespace App\Services\Contracts;

use App\Models\User;
use App\Services\Exceptions\BusinessRuleException;
use App\Services\Exceptions\ForbiddenException;
use App\Services\Exceptions\NotFoundException;

/** Visibilité des contenus (SFD RG-T-03, RG-T-04) et propriété des ressources. */
interface AccessPolicyInterface
{
    /**
     * Le contenu du propriétaire est accessible : pas de blocage par le propriétaire, et compte public,
     * suivi (abonnement approuvé) ou le sien. Toujours vrai sans propriétaire (compte supprimé).
     *
     * @throws NotFoundException si le propriétaire n'existe pas
     */
    public function canAccess(int $viewerId, ?int $ownerId): bool;

    /** Le lecteur n'a pas bloqué le propriétaire. */
    public function isUnblocked(int $viewerId, ?int $ownerId): bool;

    /** canAccess() et isUnblocked(). */
    public function canView(int $viewerId, ?int $ownerId): bool;

    /** @throws ForbiddenException|NotFoundException */
    public function ensureCanView(int $viewerId, ?int $ownerId): void;

    /** @throws ForbiddenException */
    public function ensureIsOwner(int $actorId, ?int $ownerId): void;

    /**
     * Points et trophées : un compte privé n'est visible que de ses abonnés approuvés et de lui-même.
     *
     * @throws BusinessRuleException
     */
    public function ensureCanSeePrivateContent(int $viewerId, User $owner): void;
}
