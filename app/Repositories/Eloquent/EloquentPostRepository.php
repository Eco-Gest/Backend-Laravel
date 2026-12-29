<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Models\Post;
use App\Models\UserPostParticipation;
use App\Repositories\Contracts\PostRepositoryInterface;
use Override;

final class EloquentPostRepository implements PostRepositoryInterface
{
    #[Override]
    public function findById(int $id): ?Post
    {
        return Post::query()->find($id);
    }

    #[Override]
    public function findWithDetails(int $id): ?Post
    {
        return Post::query()->with(PostRelations::DETAILS)->find($id);
    }

    #[Override]
    public function create(array $attributes): Post
    {
        return Post::query()->create($attributes);
    }

    #[Override]
    public function update(Post $post, array $attributes): Post
    {
        $post->update($attributes);

        return $post;
    }

    #[Override]
    public function delete(Post $post): void
    {
        $post->delete();
    }

    #[Override]
    public function latestWithDetails(int $page, int $perPage): array
    {
        return array_values(
            Post::query()
                ->with(PostRelations::DETAILS)
                ->orderByDesc('created_at')
                ->forPage($page, $perPage)
                ->get()
                ->all(),
        );
    }

    #[Override]
    public function searchByText(string $query, int $limit): array
    {
        return array_values(
            Post::query()
                ->with(PostRelations::SEARCH)
                ->where('title', 'ILIKE', '%' . $query . '%')
                ->orWhere('description', 'ILIKE', '%' . $query . '%')
                ->take($limit)
                ->get()
                ->all(),
        );
    }

    #[Override]
    public function countParticipations(int $postId): int
    {
        return UserPostParticipation::query()->where('post_id', $postId)->count();
    }

    #[Override]
    public function deleteActionsOfAuthor(int $authorId): void
    {
        Post::query()->where(['type' => 'action', 'author_id' => $authorId])->delete();
    }

}
