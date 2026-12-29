<?php

declare(strict_types=1);

namespace App\Services\DTO\Output;

final readonly class SearchOutput
{
    /**
     * @param list<UserOutput> $users
     * @param list<PostDetailsOutput> $posts
     */
    public function __construct(
        public array $users,
        public array $posts,
    ) {}
}
