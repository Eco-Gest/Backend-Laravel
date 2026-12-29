<?php

declare(strict_types=1);

namespace App\Services\Contracts;

use App\Services\DTO\Output\RelationOutput;
use App\Services\Exceptions\BusinessRuleException;
use App\Services\Exceptions\NotFoundException;

interface RelationServiceInterface
{
    /**
     * Abonnement immédiat à un compte public, demande en attente pour un compte privé. Refusé si
     * l'utilisateur est déjà suivi, demandé, soi-même ou bloqué par l'acteur.
     *
     * @throws NotFoundException|BusinessRuleException
     */
    public function subscribe(int $actorId, int $userId): RelationOutput;

    /** @throws NotFoundException */
    public function unsubscribe(int $actorId, int $userId): void;

    /** Notifie le demandeur. @throws NotFoundException */
    public function acceptRequest(int $actorId, int $userId): RelationOutput;

    /** @throws NotFoundException */
    public function cancelRequest(int $actorId, int $userId): void;

    /** @throws NotFoundException */
    public function declineRequest(int $actorId, int $userId): void;

    /** @throws NotFoundException */
    public function removeFollower(int $actorId, int $userId): void;

    /** @throws NotFoundException */
    public function block(int $actorId, int $userId): void;

    /** @throws NotFoundException */
    public function unblock(int $actorId, int $userId): void;
}
