<?php

declare(strict_types=1);

namespace App\Services\Contracts;

use App\Models\Post;
use App\Models\User;
use App\Models\UserPointCategory;
use App\Services\Exceptions\NotFoundException;

/** Points, trophées et badges (SFD §6). */
interface UserPointServiceInterface
{
    /**
     * Ajoute les points de la publication (niveau × nombre de jours) à son auteur et attribue les trophées.
     * Écart E-17 : le second paramètre est ignoré, les points vont toujours à l'auteur de la publication.
     */
    public function updateUserCurrentPointCategory(Post $post, ?UserPointCategory $userPointCategory): void;

    /**
     * Recalcule les points d'une action modifiée. Sans ligne de points fournie, celle de l'auteur dans
     * la catégorie de la publication est utilisée.
     *
     * @param array{category_id?: int, level?: string, type?: string, start_date?: string|null, end_date?: string|null} $updatedPost
     *
     * Nom historique, appelé par les tests unitaires.
     *
     * @SuppressWarnings("PHPMD.LongMethodName")
     */
    public function updateUserCurrentPointCategoryPostUpdated(Post $post, array $updatedPost, ?UserPointCategory $userPointCategory): void;

    /** Attribue le badge correspondant au total des points de l'utilisateur. */
    public function setNewBadge(User $user): void;

    /** @throws NotFoundException */
    public function refreshBadgeOf(int $userId): void;

    public function userTotalPoints(int $userId): int;

    /** Crée la ligne de points de la catégorie si elle n'existe pas. */
    public function createUserPointCategoryWithZeroPoint(int $userId, int $categoryId): void;
}
