<?php

declare(strict_types=1);

namespace App\Repositories\Eloquent;

use App\Models\Comment;
use App\Repositories\Contracts\CommentRepositoryInterface;
use Override;

final class EloquentCommentRepository implements CommentRepositoryInterface
{
    #[Override]
    public function findById(int $id): ?Comment
    {
        return Comment::query()->find($id);
    }

    #[Override]
    public function create(int $postId, int $authorId, string $content): Comment
    {
        return Comment::query()->create(['post_id' => $postId, 'author_id' => $authorId, 'content' => $content]);
    }

    #[Override]
    public function updateContent(Comment $comment, string $content): Comment
    {
        $comment->update(['content' => $content]);

        return $comment;
    }

    #[Override]
    public function delete(Comment $comment): void
    {
        $comment->delete();
    }
}
