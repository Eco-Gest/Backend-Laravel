<?php

declare(strict_types=1);

namespace App\Services\DTO\Output;

use Carbon\CarbonImmutable;

/**
 * Abonnement ou blocage. `follower` et `following` valent null quand ils ne sont pas renvoyés.
 *
 * DTO : un paramètre de constructeur par champ.
 *
 * @SuppressWarnings("PHPMD.ExcessiveParameterList")
 */
final readonly class RelationOutput
{
    public function __construct(
        public int $id,
        public int $followerId,
        public int $followingId,
        public string $status,
        public ?CarbonImmutable $createdAt,
        public ?CarbonImmutable $updatedAt,
        public ?UserOutput $follower = null,
        public ?UserOutput $following = null,
    ) {}
}
