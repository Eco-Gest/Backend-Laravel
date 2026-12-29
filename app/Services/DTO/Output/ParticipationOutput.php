<?php

declare(strict_types=1);

namespace App\Services\DTO\Output;

use Carbon\CarbonImmutable;

/**
 * Participation à une publication. `user` et `post` valent null quand ils ne sont pas renvoyés.
 *
 * DTO : un paramètre de constructeur par champ.
 *
 * @SuppressWarnings("PHPMD.ExcessiveParameterList")
 */
final readonly class ParticipationOutput
{
    public function __construct(
        public int $id,
        public int $postId,
        public int $participantId,
        public bool $isCompleted,
        public ?CarbonImmutable $createdAt,
        public ?CarbonImmutable $updatedAt,
        public ?UserOutput $user = null,
        public ?PostOutput $post = null,
    ) {}
}
