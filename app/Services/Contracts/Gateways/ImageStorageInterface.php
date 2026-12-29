<?php

declare(strict_types=1);

namespace App\Services\Contracts\Gateways;

use Illuminate\Http\UploadedFile;

interface ImageStorageInterface
{
    /** Enregistre l'image sous un nom généré par le serveur et renvoie son chemin relatif. */
    public function store(UploadedFile $image, string $directory): string;

    public function delete(string $path): void;

    /** Chemin absolu d'une image lisible, ou null si le chemin sort du dossier des images ou n'existe pas. */
    public function readablePath(string $path): ?string;
}
