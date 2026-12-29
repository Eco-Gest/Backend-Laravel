<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Post;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use App\Repositories\Contracts\ParticipationRepositoryInterface;
use App\Repositories\Contracts\PostRepositoryInterface;
use App\Repositories\Contracts\TagRepositoryInterface;
use App\Services\Contracts\AccessPolicyInterface;
use App\Services\Contracts\Gateways\TransactionManagerInterface;
use App\Services\Contracts\PostServiceInterface;
use App\Services\Contracts\TagServiceInterface;
use App\Services\Contracts\UserPointServiceInterface;
use App\Services\DTO\Input\CreatePostInput;
use App\Services\DTO\Input\UpdatePostInput;
use App\Services\DTO\Output\PostDetailsOutput;
use App\Services\DTO\Output\PostOutput;
use App\Services\Enums\PostType;
use App\Services\Exceptions\BusinessRuleException;
use App\Services\Exceptions\ConflictException;
use App\Services\Exceptions\NotFoundException;
use App\Services\Mappers\PostMapper;
use Override;

/**
 * Service central des publications : il orchestre tags, participations et points, chacun derrière son
 * interface.
 *
 * Le constructeur reçoit une dépendance par paramètre (10 au plus, conventions §6).
 *
 * @SuppressWarnings("PHPMD.CouplingBetweenObjects")
 * @SuppressWarnings("PHPMD.ExcessiveParameterList")
 */
final class PostService implements PostServiceInterface
{
    private const FEED_PAGE_SIZE = 8;

    private const MISSING_DATES = 'Start date or end date can not be null.';

    public function __construct(
        private readonly PostRepositoryInterface $posts,
        private readonly CategoryRepositoryInterface $categories,
        private readonly TagRepositoryInterface $tagRepository,
        private readonly ParticipationRepositoryInterface $participations,
        private readonly TagServiceInterface $tags,
        private readonly UserPointServiceInterface $points,
        private readonly AccessPolicyInterface $access,
        private readonly TransactionManagerInterface $transaction,
        private readonly PostMapper $mapper,
    ) {}

    #[Override]
    public function feed(int $viewerId, int $page): array
    {
        return $this->visibleDetails($viewerId, $this->posts->latestWithDetails($page, self::FEED_PAGE_SIZE));
    }

    #[Override]
    public function create(CreatePostInput $input): PostOutput
    {
        if ($this->categories->findById($input->categoryId) === null) {
            throw new NotFoundException('Category not found.');
        }
        if ($input->type === PostType::Challenge->value && ($input->startDate === null || $input->endDate === null)) {
            throw new BusinessRuleException(self::MISSING_DATES);
        }

        return $this->mapper->toOutput($this->transaction->run(fn(): Post => $this->storePost($input)));
    }

    #[Override]
    public function show(int $viewerId, int $postId): PostDetailsOutput
    {
        $post = $this->posts->findWithDetails($postId) ?? throw new NotFoundException();
        $this->access->ensureCanView($viewerId, $post->author_id);

        return $this->mapper->toDetailsOutput($post);
    }

    #[Override]
    public function update(UpdatePostInput $input): PostOutput
    {
        $post = $this->posts->findById($input->postId) ?? throw new NotFoundException();
        $this->access->ensureIsOwner($input->actorId, $post->author_id);
        if ($this->posts->countParticipations($post->id) > 1) {
            throw new ConflictException('You can not update a post with participants.');
        }
        $attributes = $input->attributes;
        if (isset($attributes['type']) && (($attributes['start_date'] ?? null) === null || ($attributes['end_date'] ?? null) === null)) {
            throw new BusinessRuleException(self::MISSING_DATES);
        }
        if ($this->categories->findById($attributes['category_id']) === null) {
            throw new NotFoundException();
        }

        return $this->mapper->toOutput($this->transaction->run(fn(): Post => $this->applyUpdate($post, $input)));
    }

    #[Override]
    public function delete(int $actorId, int $postId): void
    {
        $post = $this->posts->findById($postId) ?? throw new NotFoundException();
        $this->access->ensureIsOwner($actorId, $post->author_id);

        $this->posts->delete($post);
    }

    #[Override]
    public function getPostsByTag(string $label, ?int $viewerId = null): ?array
    {
        $tag = $this->tagRepository->findByLabel($label);
        if ($tag === null) {
            return null;
        }

        $posts = $this->tagRepository->postsWithDetails($tag);

        return $viewerId === null ? $this->mapper->toDetailsOutputs($posts) : $this->visibleDetails($viewerId, $posts);
    }

    #[Override]
    public function addAuthorPostToUserPostParticipation(Post $post): void
    {
        $authorId = (int) $post->author_id;
        $this->participations->create([
            'participant_id' => $authorId,
            'post_id' => $post->id,
            'is_completed' => $post->type === PostType::Action->value,
        ]);

        $this->points->createUserPointCategoryWithZeroPoint($authorId, $post->category_id);
    }

    /**
     * @param list<Post> $posts
     * @return list<PostDetailsOutput>
     */
    private function visibleDetails(int $viewerId, array $posts): array
    {
        $visible = array_filter($posts, fn(Post $post): bool => $this->access->canView($viewerId, $post->author_id));

        return $this->mapper->toDetailsOutputs($visible);
    }

    private function storePost(CreatePostInput $input): Post
    {
        $post = $this->posts->create([
            'author_id' => $input->authorId,
            'category_id' => $input->categoryId,
            'type' => $input->type,
            'level' => $input->level,
            'title' => $input->title,
            'description' => $input->description,
            'position' => $input->position,
            'start_date' => $input->startDate,
            'end_date' => $input->endDate,
        ]);
        $this->addAuthorPostToUserPostParticipation($post);

        if ($input->type !== PostType::Challenge->value) {
            $this->points->updateUserCurrentPointCategory($post, null);
            $this->points->refreshBadgeOf($input->authorId);
        }
        if ($input->tags !== null) {
            $this->tagRepository->attachToPost($post, $this->tags->idsForLabels($input->tags));
        }

        return $post;
    }

    private function applyUpdate(Post $post, UpdatePostInput $input): Post
    {
        if ($post->type !== PostType::Challenge->value) {
            $this->points->updateUserCurrentPointCategoryPostUpdated($post, $input->attributes, null);
            $this->points->refreshBadgeOf($input->actorId);
        }
        if ($input->tags !== null) {
            $this->syncTags($post, $input->tags);
        }

        return $this->posts->update($post, $input->attributes);
    }

    /** @param list<string> $labels */
    private function syncTags(Post $post, array $labels): void
    {
        $newIds = $this->tags->idsForLabels($labels);
        $oldIds = $this->tagRepository->idsOfPost($post);

        $this->tagRepository->detachFromPost($post, array_values(array_diff($oldIds, $newIds)));
        $this->tagRepository->attachToPost($post, array_values(array_diff($newIds, $oldIds)));
    }
}
