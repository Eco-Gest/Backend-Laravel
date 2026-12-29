<?php

declare(strict_types=1);

namespace App\Services\DTO\Input;

/**
 * DTO : un paramètre de constructeur par champ.
 *
 * @SuppressWarnings("PHPMD.ExcessiveParameterList")
 */
final readonly class CreatePostInput
{
    /** @param list<string>|null $tags libellés, null si aucun tag n'est envoyé */
    public function __construct(
        public int $authorId,
        public int $categoryId,
        public string $type,
        public string $level,
        public ?string $title,
        public ?string $description,
        public ?string $position,
        public ?string $startDate,
        public ?string $endDate,
        public ?array $tags,
    ) {}
}
