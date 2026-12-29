<?php

declare(strict_types=1);

namespace App\Repositories\Contracts;

use App\Models\Comment;

interface CommentRepositoryInterface
{
    public function findById(int $id): ?Comment;

    public function create(int $postId, int $authorId, string $content): Comment;

    public function updateContent(Comment $comment, string $content): Comment;

    public function delete(Comment $comment): void;
}
