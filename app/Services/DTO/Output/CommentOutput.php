<?php

declare(strict_types=1);

namespace App\Services\DTO\Output;

use Carbon\CarbonImmutable;

/**
 * `author` vaut null quand l'auteur n'est pas renvoyé.
 *
 * DTO : un paramètre de constructeur par champ.
 *
 * @SuppressWarnings("PHPMD.ExcessiveParameterList")
 */
final readonly class CommentOutput
{
    public function __construct(
        public int $id,
        public int $postId,
        public ?int $authorId,
        public string $content,
        public ?CarbonImmutable $createdAt,
        public ?CarbonImmutable $updatedAt,
        public ?UserOutput $author = null,
    ) {}
}
