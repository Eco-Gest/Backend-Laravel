<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Models\UserPostParticipation;
use App\Repositories\Contracts\ParticipationRepositoryInterface;
use Override;

final class EloquentParticipationRepository implements ParticipationRepositoryInterface
{
    #[Override]
    public function find(int $postId, int $participantId): ?UserPostParticipation
    {
        return UserPostParticipation::query()
            ->where(['post_id' => $postId, 'participant_id' => $participantId])
            ->first();
    }

    #[Override]
    public function exists(int $postId, int $participantId): bool
    {
        return UserPostParticipation::query()
            ->where(['post_id' => $postId, 'participant_id' => $participantId])
            ->exists();
    }

    #[Override]
    public function create(array $attributes): UserPostParticipation
    {
        return UserPostParticipation::query()->create($attributes);
    }

    #[Override]
    public function update(UserPostParticipation $participation, array $attributes): UserPostParticipation
    {
        $participation->update($attributes);

        return $participation;
    }

    #[Override]
    public function forPostWithUsers(int $postId): array
    {
        return array_values(UserPostParticipation::query()->with('users')->where('post_id', $postId)->get()->all());
    }

    #[Override]
    public function forParticipantWithPosts(int $participantId): array
    {
        return array_values(
            UserPostParticipation::query()->with('posts')->where('participant_id', $participantId)->get()->all(),
        );
    }

    #[Override]
    public function forParticipantWithPostDetails(int $participantId, bool $isCompleted): array
    {
        return array_values(
            UserPostParticipation::query()
                ->with(PostRelations::PARTICIPATION_DETAILS)
                ->where(['participant_id' => $participantId, 'is_completed' => $isCompleted])
                ->get()
                ->all(),
        );
    }
}
