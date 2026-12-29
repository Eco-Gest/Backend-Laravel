<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Post;
use App\Models\UserPostParticipation;
use App\Repositories\Contracts\ParticipationRepositoryInterface;
use App\Services\Contracts\AccessPolicyInterface;
use App\Services\Contracts\Gateways\ClockInterface;
use App\Services\Contracts\UserActivityServiceInterface;
use App\Services\DTO\Output\PostDetailsOutput;
use App\Services\Enums\PostType;
use App\Services\Exceptions\ForbiddenException;
use App\Services\Exceptions\NotFoundException;
use App\Services\Mappers\PostMapper;
use Override;

final class UserActivityService implements UserActivityServiceInterface
{
    public function __construct(
        private readonly ParticipationRepositoryInterface $participations,
        private readonly AccessPolicyInterface $access,
        private readonly ClockInterface $clock,
        private readonly PostMapper $mapper,
    ) {}

    #[Override]
    public function participations(int $viewerId, int $userId): array
    {
        $this->ensureCanView($viewerId, $userId);

        return array_map($this->mapper->toParticipationOutput(...), $this->participations->forParticipantWithPosts($userId));
    }

    #[Override]
    public function actions(int $viewerId, int $userId): array
    {
        $this->ensureCanView($viewerId, $userId);

        return $this->postsOf($userId, true, static fn(Post $post): bool => $post->type === PostType::Action->value);
    }

    #[Override]
    public function completedChallenges(int $viewerId, int $userId): array
    {
        $this->ensureCanView($viewerId, $userId);

        return $this->postsOf($userId, true, $this->isChallenge(...));
    }

    #[Override]
    public function challengesInProgress(int $viewerId, int $userId): array
    {
        $this->ensureCanView($viewerId, $userId);

        return $this->postsOf($userId, false, $this->isChallenge(...));
    }

    #[Override]
    public function abandonedChallenges(int $viewerId, int $userId): array
    {
        $this->ensureCanView($viewerId, $userId);

        return [];
    }

    #[Override]
    public function nextChallenges(int $viewerId, int $userId): array
    {
        $this->ensureCanView($viewerId, $userId);
        $today = $this->clock->now()->toDateString();

        return $this->postsOf(
            $userId,
            false,
            fn(Post $post): bool => $this->isChallenge($post) && (string) $post->start_date > $today,
        );
    }

    /** @throws NotFoundException|ForbiddenException */
    private function ensureCanView(int $viewerId, int $userId): void
    {
        $this->access->ensureCanView($viewerId, $userId);
    }

    private function isChallenge(Post $post): bool
    {
        return $post->type === PostType::Challenge->value;
    }

    /**
     * @param callable(Post): bool $filter
     * @return list<PostDetailsOutput>
     */
    private function postsOf(int $userId, bool $isCompleted, callable $filter): array
    {
        $posts = array_filter(
            array_map(
                static fn(UserPostParticipation $participation): ?Post => $participation->posts,
                $this->participations->forParticipantWithPostDetails($userId, $isCompleted),
            ),
            static fn(?Post $post): bool => $post !== null && $filter($post),
        );

        return $this->mapper->toDetailsOutputs($posts);
    }
}
