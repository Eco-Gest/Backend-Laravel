<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Models\Post;
use App\Models\Tag;
use App\Repositories\Contracts\TagRepositoryInterface;
use Illuminate\Database\Eloquent\Builder;
use Override;

final class EloquentTagRepository implements TagRepositoryInterface
{
    #[Override]
    public function all(): array
    {
        return array_values(Tag::query()->get()->all());
    }

    #[Override]
    public function findByLabel(string $label): ?Tag
    {
        return Tag::query()->where('label', $label)->first();
    }

    #[Override]
    public function create(string $label): Tag
    {
        return Tag::query()->create(['label' => $label]);
    }

    #[Override]
    public function postsWithDetails(Tag $tag): array
    {
        return array_values(
            Post::query()
                ->with(PostRelations::DETAILS)
                ->whereHas('tags', static fn(Builder $query): Builder => $query->whereKey($tag->id))
                ->orderBy('id')
                ->get()
                ->all(),
        );
    }

    #[Override]
    public function postsOfMatchingTags(string $query, int $limit): array
    {
        $tags = Tag::query()->with('tag_post.posts')->where('label', 'ILIKE', '%' . $query . '%')->take($limit)->get();

        $posts = [];
        foreach ($tags as $tag) {
            foreach ($tag->tag_post as $tagPost) {
                if ($tagPost->posts !== null) {
                    $posts[] = $tagPost->posts;
                }
            }
        }

        return $posts;
    }

    #[Override]
    public function idsOfPost(Post $post): array
    {
        return array_values(array_map(intval(...), $post->tags()->pluck('tags.id')->all()));
    }

    #[Override]
    public function attachToPost(Post $post, array $tagIds): void
    {
        $post->tags()->attach($tagIds);
    }

    #[Override]
    public function detachFromPost(Post $post, array $tagIds): void
    {
        $post->tags()->detach($tagIds);
    }
}
