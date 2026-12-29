<?php

declare(strict_types=1);

namespace App\Services\DTO\Input;

/**
 * Modification d'une publication : seuls les champs présents dans `attributes` sont modifiés.
 */
final readonly class UpdatePostInput
{
    /**
     * @param array{
     *     category_id: int,
     *     title?: string|null,
     *     description?: string|null,
     *     position?: string|null,
     *     type?: string,
     *     level?: string,
     *     start_date?: string|null,
     *     end_date?: string|null,
     * } $attributes
     * @param list<string>|null $tags nouvelle liste complète de libellés, null pour ne pas y toucher
     */
    public function __construct(
        public int $actorId,
        public int $postId,
        public array $attributes,
        public ?array $tags,
    ) {}
}
