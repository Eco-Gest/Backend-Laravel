<?php

declare(strict_types=1);

namespace App\Services\DTO\Output;

/**
 * Profil d'un utilisateur. `isRestricted` : contenu masqué (compte privé non suivi, blocage).
 *
 * DTO : un paramètre de constructeur par champ.
 *
 * @SuppressWarnings("PHPMD.ExcessiveParameterList")
 */
final readonly class UserProfileOutput
{
    /**
     * @param list<TrophyOutput> $trophies
     * @param list<ParticipationOutput> $participations
     * @param list<RelationOutput> $followers
     * @param list<RelationOutput> $followings
     */
    public function __construct(
        public UserOutput $user,
        public int $totalPoint,
        public array $trophies,
        public array $participations,
        public array $followers,
        public array $followings,
        public bool $isRestricted,
    ) {}
}
