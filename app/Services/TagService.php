<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\Contracts\TagRepositoryInterface;
use App\Services\Contracts\TagServiceInterface;
use App\Services\DTO\Output\TagOutput;
use App\Services\Exceptions\NotFoundException;
use App\Services\Mappers\CatalogMapper;
use App\Services\Mappers\PostMapper;
use Override;

final class TagService implements TagServiceInterface
{
    private const SEARCHED_TAGS = 5;

    public function __construct(
        private readonly TagRepositoryInterface $tags,
        private readonly CatalogMapper $catalog,
        private readonly PostMapper $mapper,
    ) {}

    #[Override]
    public function all(): array
    {
        return array_map($this->catalog->toTagOutput(...), $this->tags->all());
    }

    #[Override]
    public function create(string $label): TagOutput
    {
        return $this->catalog->toTagOutput($this->tags->findByLabel($label) ?? $this->tags->create($label));
    }

    #[Override]
    public function show(string $label): TagOutput
    {
        return $this->catalog->toTagOutput($this->tags->findByLabel($label) ?? throw new NotFoundException());
    }

    #[Override]
    public function idsForLabels(array $labels): array
    {
        return array_map(
            fn(string $label): int => ($this->tags->findByLabel($label) ?? $this->tags->create($label))->id,
            array_values(array_unique($labels)),
        );
    }

    #[Override]
    public function searchTag(string $query): array
    {
        return array_map($this->mapper->toOutput(...), $this->tags->postsOfMatchingTags($query, self::SEARCHED_TAGS));
    }
}
