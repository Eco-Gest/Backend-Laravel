<?php

declare(strict_types=1);

namespace App\Services\Contracts;

use App\Services\DTO\Output\PostOutput;
use App\Services\DTO\Output\TagOutput;
use App\Services\Exceptions\NotFoundException;

interface TagServiceInterface
{
    /** @return list<TagOutput> */
    public function all(): array;

    /** Un libellé déjà utilisé renvoie le tag existant (libellés uniques). */
    public function create(string $label): TagOutput;

    /** @throws NotFoundException */
    public function show(string $label): TagOutput;

    /**
     * Identifiants des tags portant ces libellés, sans doublon ; les tags inconnus sont créés.
     *
     * @param list<string> $labels
     * @return list<int>
     */
    public function idsForLabels(array $labels): array;

    /** @return list<PostOutput> publications des tags dont le libellé contient le texte (5 tags au plus) */
    public function searchTag(string $query): array;
}
