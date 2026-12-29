<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\UserPostParticipation;

interface ParticipationRepositoryInterface
{
    public function find(int $postId, int $participantId): ?UserPostParticipation;

    public function exists(int $postId, int $participantId): bool;

    /** @param array<string, mixed> $attributes */
    public function create(array $attributes): UserPostParticipation;

    /** @param array<string, mixed> $attributes */
    public function update(UserPostParticipation $participation, array $attributes): UserPostParticipation;

    /** @return list<UserPostParticipation> participants de la publication, avec l'utilisateur */
    public function forPostWithUsers(int $postId): array;

    /** @return list<UserPostParticipation> participations de l'utilisateur, avec la publication */
    public function forParticipantWithPosts(int $participantId): array;

    /** @return list<UserPostParticipation> participations terminées ou non, avec la publication et ses relations d'affichage */
    public function forParticipantWithPostDetails(int $participantId, bool $isCompleted): array;
}
