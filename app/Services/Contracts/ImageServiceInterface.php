<?php

declare(strict_types=1);

namespace App\Services\Contracts;

use App\Services\Exceptions\ForbiddenException;
use App\Services\Exceptions\NotFoundException;
use Illuminate\Http\UploadedFile;

interface ImageServiceInterface
{
    /** Réservé à l'auteur de la publication (écart E-03). @throws NotFoundException|ForbiddenException */
    public function uploadPostImage(int $actorId, int $postId, UploadedFile $image): void;

    /** Réservé à l'utilisateur lui-même (écart E-03). @throws NotFoundException|ForbiddenException */
    public function uploadUserImage(int $actorId, int $userId, UploadedFile $image): void;

    /** Chemin absolu de l'image (écart E-04 : limité au dossier des images). @throws NotFoundException */
    public function readablePath(string $path): string;
}
