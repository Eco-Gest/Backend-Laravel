<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Post;
use App\Repositories\Contracts\PostRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Services\Contracts\AccessPolicyInterface;
use App\Services\Contracts\SearchServiceInterface;
use App\Services\DTO\Output\SearchOutput;
use App\Services\Mappers\PostMapper;
use App\Services\Mappers\UserMapper;
use Override;

/**
 * Recherche insensible à la casse dans les pseudos et e-mails, et dans le titre et la description des
 * publications visibles. Écart E-19 : les tags ne sont pas pris en compte.
 */
final class SearchService implements SearchServiceInterface
{
    private const LIMIT = 10;

    public function __construct(
        private readonly UserRepositoryInterface $users,
        private readonly PostRepositoryInterface $posts,
        private readonly AccessPolicyInterface $access,
        private readonly UserMapper $userMapper,
        private readonly PostMapper $postMapper,
    ) {}

    #[Override]
    public function search(int $viewerId, string $query): SearchOutput
    {
        $posts = array_filter(
            $this->posts->searchByText($query, self::LIMIT),
            fn(Post $post): bool => $this->access->canView($viewerId, $post->author_id),
        );

        return new SearchOutput(
            users: array_map($this->userMapper->toOutput(...), $this->users->searchByUsernameOrEmail($query, self::LIMIT)),
            posts: $this->postMapper->toDetailsOutputs($posts),
        );
    }
}
