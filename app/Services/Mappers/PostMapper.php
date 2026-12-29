<?php

declare(strict_types=1);

namespace App\Services\Mappers;

use App\Models\Comment;
use App\Models\Like;
use App\Models\Post;
use App\Models\UserPostParticipation;
use App\Services\DTO\Output\CommentOutput;
use App\Services\DTO\Output\LikeOutput;
use App\Services\DTO\Output\ParticipationOutput;
use App\Services\DTO\Output\PostDetailsOutput;
use App\Services\DTO\Output\PostOutput;

/** DAO → DTO de sortie. Une relation n'est reprise que si elle a été chargée par le repository. */
final class PostMapper
{
    public function __construct(
        private readonly UserMapper $users,
        private readonly CatalogMapper $catalog,
    ) {}

    public function toOutput(Post $post): PostOutput
    {
        return new PostOutput(
            id: $post->id,
            categoryId: (int) $post->category_id,
            authorId: $post->author_id,
            title: $post->title,
            description: $post->description,
            image: $post->image,
            position: $post->position,
            type: $post->type,
            level: $post->level,
            startDate: $post->start_date,
            endDate: $post->end_date,
            createdAt: $post->created_at?->toImmutable(),
            updatedAt: $post->updated_at?->toImmutable(),
        );
    }

    public function toDetailsOutput(Post $post): PostDetailsOutput
    {
        $author = $post->user;
        $category = $post->category;

        return new PostDetailsOutput(
            post: $this->toOutput($post),
            category: $category === null ? null : $this->catalog->toCategoryOutput($category),
            tags: $post->relationLoaded('tags') ? array_values($post->tags->map($this->catalog->toTagOutput(...))->all()) : null,
            likes: array_values($post->like->map($this->toLikeOutput(...))->all()),
            comments: array_values($post->comment->map($this->toCommentOutput(...))->all()),
            author: $author === null ? null : $this->users->toOutput($author),
            participations: array_values($post->userPostParticipation->map($this->toParticipationOutput(...))->all()),
        );
    }

    /**
     * @param iterable<Post> $posts
     * @return list<PostDetailsOutput>
     */
    public function toDetailsOutputs(iterable $posts): array
    {
        $outputs = [];
        foreach ($posts as $post) {
            $outputs[] = $this->toDetailsOutput($post);
        }

        return $outputs;
    }

    public function toLikeOutput(Like $like): LikeOutput
    {
        return new LikeOutput(
            id: $like->id,
            postId: (int) $like->post_id,
            userId: (int) $like->user_id,
            createdAt: $like->created_at?->toImmutable(),
            updatedAt: $like->updated_at?->toImmutable(),
        );
    }

    public function toCommentOutput(Comment $comment): CommentOutput
    {
        $author = $comment->relationLoaded('users') ? $comment->users : null;

        return new CommentOutput(
            id: $comment->id,
            postId: (int) $comment->post_id,
            authorId: $comment->author_id,
            content: $comment->content,
            createdAt: $comment->created_at?->toImmutable(),
            updatedAt: $comment->updated_at?->toImmutable(),
            author: $author === null ? null : $this->users->toOutput($author),
        );
    }

    public function toParticipationOutput(UserPostParticipation $participation): ParticipationOutput
    {
        $user = $participation->relationLoaded('users') ? $participation->users : null;
        $post = $participation->relationLoaded('posts') ? $participation->posts : null;

        return new ParticipationOutput(
            id: $participation->id,
            postId: (int) $participation->post_id,
            participantId: (int) $participation->participant_id,
            isCompleted: (bool) $participation->is_completed,
            createdAt: $participation->created_at?->toImmutable(),
            updatedAt: $participation->updated_at?->toImmutable(),
            user: $user === null ? null : $this->users->toOutput($user),
            post: $post === null ? null : $this->toOutput($post),
        );
    }
}
