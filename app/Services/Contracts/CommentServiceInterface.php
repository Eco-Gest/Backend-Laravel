<?php

declare(strict_types=1);

namespace App\Services\Contracts;

use App\Services\DTO\Output\CommentOutput;
use App\Services\Exceptions\ForbiddenException;
use App\Services\Exceptions\NotFoundException;

interface CommentServiceInterface
{
    /** Notifie les participants de la publication, sauf l'auteur du commentaire. @throws NotFoundException */
    public function comment(int $actorId, int $postId, string $content): CommentOutput;

    /** Réservé à l'auteur du commentaire (écart E-02). @throws NotFoundException|ForbiddenException */
    public function update(int $actorId, int $commentId, string $content): CommentOutput;

    /** Réservé à l'auteur du commentaire (écart E-02). @throws NotFoundException|ForbiddenException */
    public function delete(int $actorId, int $commentId): void;
}
