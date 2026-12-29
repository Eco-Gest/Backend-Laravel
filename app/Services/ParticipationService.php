<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\UserPostParticipation;
use App\Repositories\Contracts\ParticipationRepositoryInterface;
use App\Repositories\Contracts\PointRepositoryInterface;
use App\Repositories\Contracts\PostRepositoryInterface;
use App\Services\Contracts\Gateways\TransactionManagerInterface;
use App\Services\Contracts\ParticipationServiceInterface;
use App\Services\Contracts\UserPointServiceInterface;
use App\Services\DTO\Output\ParticipationOutput;
use App\Services\Exceptions\BusinessRuleException;
use App\Services\Exceptions\ForbiddenException;
use App\Services\Exceptions\NotFoundException;
use App\Services\Mappers\PostMapper;
use Override;

/**
 * Le constructeur reçoit une dépendance par paramètre (10 au plus, conventions §6).
 *
 * @SuppressWarnings("PHPMD.ExcessiveParameterList")
 */
final class ParticipationService implements ParticipationServiceInterface
{
    public function __construct(
        private readonly ParticipationRepositoryInterface $participations,
        private readonly PostRepositoryInterface $posts,
        private readonly PointRepositoryInterface $pointRepository,
        private readonly UserPointServiceInterface $points,
        private readonly TransactionManagerInterface $transaction,
        private readonly PostMapper $mapper,
    ) {}

    #[Override]
    public function participants(int $postId): array
    {
        return array_map($this->mapper->toParticipationOutput(...), $this->participations->forPostWithUsers($postId));
    }

    #[Override]
    public function join(int $actorId, int $postId): ParticipationOutput
    {
        $post = $this->posts->findById($postId) ?? throw new NotFoundException('Post not found.');
        if ($this->participations->exists($postId, $actorId)) {
            throw new BusinessRuleException('User already participate to this post.');
        }

        $participation = $this->transaction->run(function () use ($actorId, $post): UserPostParticipation {
            $participation = $this->participations->create([
                'participant_id' => $actorId,
                'post_id' => $post->id,
                'is_completed' => false,
            ]);
            $this->points->createUserPointCategoryWithZeroPoint($actorId, $post->category_id);

            return $participation;
        });

        return $this->mapper->toParticipationOutput($participation);
    }

    #[Override]
    public function updateMine(int $actorId, int $postId, ?bool $isCompleted): ParticipationOutput
    {
        $participation = $this->participations->find($postId, $actorId) ?? throw new NotFoundException();
        $attributes = $isCompleted === null ? [] : ['is_completed' => $isCompleted];

        return $this->mapper->toParticipationOutput($this->participations->update($participation, $attributes));
    }

    #[Override]
    public function leave(int $actorId, int $postId, int $userId): void
    {
        throw new ForbiddenException();
    }

    #[Override]
    public function endChallenge(int $actorId, int $postId): ParticipationOutput
    {
        $participation = $this->participations->find($postId, $actorId) ?? throw new NotFoundException();
        $post = $this->posts->findById($postId) ?? throw new NotFoundException();
        if ($this->pointRepository->find($actorId, $post->category_id) === null) {
            throw new NotFoundException();
        }

        $this->transaction->run(function () use ($actorId, $post, $participation): void {
            $this->points->updateUserCurrentPointCategory($post, null);
            $this->points->refreshBadgeOf($actorId);
            $this->participations->update($participation, ['is_completed' => true]);
        });

        return $this->mapper->toParticipationOutput($participation);
    }
}
