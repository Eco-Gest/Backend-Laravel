<?php

declare(strict_types=1);

namespace App\Services\Contracts;

use App\Services\DTO\Output\ParticipationOutput;
use App\Services\Exceptions\BusinessRuleException;
use App\Services\Exceptions\ForbiddenException;
use App\Services\Exceptions\NotFoundException;

interface ParticipationServiceInterface
{
    /** @return list<ParticipationOutput> */
    public function participants(int $postId): array;

    /** @throws NotFoundException|BusinessRuleException */
    public function join(int $actorId, int $postId): ParticipationOutput;

    /** Change l'état sans attribuer de points (écart E-07). @throws NotFoundException */
    public function updateMine(int $actorId, int $postId, ?bool $isCompleted): ParticipationOutput;

    /** Écart E-07 : quitter un défi est toujours refusé. @throws ForbiddenException */
    public function leave(int $actorId, int $postId, int $userId): void;

    /** Termine le défi, attribue les points et recalcule le badge. @throws NotFoundException */
    public function endChallenge(int $actorId, int $postId): ParticipationOutput;
}
