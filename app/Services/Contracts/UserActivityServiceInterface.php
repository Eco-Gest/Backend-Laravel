<?php

declare(strict_types=1);

namespace App\Services\Contracts;

use App\Services\DTO\Output\ParticipationOutput;
use App\Services\DTO\Output\PostDetailsOutput;
use App\Services\Exceptions\ForbiddenException;
use App\Services\Exceptions\NotFoundException;

/** Historique d'un utilisateur : participations, actions et défis. Chaque méthode vérifie la visibilité. */
interface UserActivityServiceInterface
{
    /**
     * @return list<ParticipationOutput>
     *
     * @throws NotFoundException|ForbiddenException
     */
    public function participations(int $viewerId, int $userId): array;

    /**
     * @return list<PostDetailsOutput>
     *
     * @throws NotFoundException|ForbiddenException
     */
    public function actions(int $viewerId, int $userId): array;

    /**
     * @return list<PostDetailsOutput>
     *
     * @throws NotFoundException|ForbiddenException
     */
    public function completedChallenges(int $viewerId, int $userId): array;

    /**
     * Écart E-05 : inclut aussi les défis futurs et expirés.
     *
     * @return list<PostDetailsOutput>
     *
     * @throws NotFoundException|ForbiddenException
     */
    public function challengesInProgress(int $viewerId, int $userId): array;

    /**
     * Écart E-05 : toujours vide.
     *
     * @return list<PostDetailsOutput>
     *
     * @throws NotFoundException|ForbiddenException
     */
    public function abandonedChallenges(int $viewerId, int $userId): array;

    /**
     * @return list<PostDetailsOutput>
     *
     * @throws NotFoundException|ForbiddenException
     */
    public function nextChallenges(int $viewerId, int $userId): array;
}
