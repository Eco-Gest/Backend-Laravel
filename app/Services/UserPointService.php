<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Post;
use App\Models\User;
use App\Models\UserPointCategory;
use App\Repositories\Contracts\PointRepositoryInterface;
use App\Repositories\Contracts\RewardRepositoryInterface;
use App\Repositories\Contracts\TrophyRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Services\Contracts\UserPointServiceInterface;
use App\Services\Enums\Level;
use App\Services\Exceptions\NotFoundException;
use Carbon\CarbonImmutable;
use Carbon\Exceptions\InvalidFormatException;
use LogicException;
use Override;

final class UserPointService implements UserPointServiceInterface
{
    public function __construct(
        private readonly PointRepositoryInterface $points,
        private readonly TrophyRepositoryInterface $trophies,
        private readonly RewardRepositoryInterface $rewards,
        private readonly UserRepositoryInterface $users,
    ) {}

    #[Override]
    public function updateUserCurrentPointCategory(Post $post, ?UserPointCategory $userPointCategory): void
    {
        $authorId = (int) $post->author_id;
        $points = $this->points->find($authorId, $post->category_id) ?? $this->points->create($authorId, $post->category_id);
        $pointsToAdd = Level::pointsPerDayOf($post->level) * $this->numberOfDays($post->start_date, $post->end_date, $post->type);
        $points->current_point += $pointsToAdd;
        $points->total_point += $pointsToAdd;

        $trophyThreshold = ($this->rewards->trophy() ?? throw new LogicException('Trophy reward is missing.'))->point;
        while ($points->current_point >= $trophyThreshold) {
            $points->current_point -= $trophyThreshold;
            $this->trophies->create($points->user_id, $points->category_id);
        }

        $this->points->save($points);
    }

    /**
     * Nom historique, appelé par les tests unitaires.
     *
     * @SuppressWarnings("PHPMD.LongMethodName")
     */
    #[Override]
    public function updateUserCurrentPointCategoryPostUpdated(Post $post, array $updatedPost, ?UserPointCategory $userPointCategory): void
    {
        $level = $updatedPost['level'] ?? $post->level;
        $categoryId = $updatedPost['category_id'] ?? $post->category_id;
        $oldPoints = Level::pointsPerDayOf($post->level) * $this->numberOfDays($post->start_date, $post->end_date, $post->type);
        $newPoints = Level::pointsPerDayOf($level)
            * $this->numberOfDays($updatedPost['start_date'] ?? '', $updatedPost['end_date'] ?? '', $updatedPost['type'] ?? '');

        if ($categoryId !== $post->category_id) {
            $this->moveToCategory($post, ['level' => $level, 'category_id' => $categoryId] + $updatedPost, $oldPoints);

            return;
        }
        $points = $userPointCategory ?? $this->points->find((int) $post->author_id, $post->category_id);
        if ($oldPoints === $newPoints || $points === null) {
            return;
        }

        $points->current_point += $newPoints - $oldPoints;
        $this->points->save($points);
    }

    #[Override]
    public function setNewBadge(User $user): void
    {
        $badge = $this->rewards->badgeFor($this->points->totalForUser($user->id))
            ?? throw new LogicException('Badge reward is missing.');

        $this->users->update($user, ['badge_id' => $badge->id]);
    }

    #[Override]
    public function refreshBadgeOf(int $userId): void
    {
        $this->setNewBadge($this->users->findById($userId) ?? throw new NotFoundException());
    }

    #[Override]
    public function userTotalPoints(int $userId): int
    {
        return $this->points->totalForUser($userId);
    }

    #[Override]
    public function createUserPointCategoryWithZeroPoint(int $userId, int $categoryId): void
    {
        if ($this->points->find($userId, $categoryId) === null) {
            $this->points->create($userId, $categoryId);
        }
    }

    /**
     * Changement de catégorie : les points sont retirés des points courants de l'ancienne catégorie,
     * puis ajoutés à la nouvelle comme pour une nouvelle publication.
     *
     * @param array{category_id?: int, level?: string, type?: string, start_date?: string|null, end_date?: string|null} $updatedPost
     */
    private function moveToCategory(Post $post, array $updatedPost, int $oldPoints): void
    {
        $oldCategoryPoints = $this->points->find((int) $post->author_id, $post->category_id);
        if ($oldCategoryPoints !== null) {
            $oldCategoryPoints->current_point -= $oldPoints;
            $this->points->save($oldCategoryPoints);
        }

        $this->updateUserCurrentPointCategory(new Post($updatedPost + ['author_id' => $post->author_id]), null);
    }

    /**
     * Nombre de jours d'une publication : jours entre les deux dates inclus, 1 s'il manque une date
     * ou le type. Une date vide ou invalide vaut le 1er janvier 1970 (comportement historique).
     */
    private function numberOfDays(?string $startDate, ?string $endDate, ?string $type): int
    {
        if ($startDate === null || $endDate === null || $type === null) {
            return 1;
        }

        return (int) $this->toDate($startDate)->diffInDays($this->toDate($endDate), true) + 1;
    }

    private function toDate(string $date): CarbonImmutable
    {
        if (trim($date) === '') {
            return CarbonImmutable::createFromTimestampUTC(0);
        }

        try {
            return CarbonImmutable::parse($date, 'UTC')->startOfDay();
        } catch (InvalidFormatException) {
            return CarbonImmutable::createFromTimestampUTC(0);
        }
    }
}
