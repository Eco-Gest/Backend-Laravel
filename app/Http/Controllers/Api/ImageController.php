<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\UploadImageRequest;
use App\Services\Contracts\ImageServiceInterface;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

final class ImageController extends Controller
{
    public function __construct(
        private readonly ImageServiceInterface $images,
    ) {}

    /**
     * Image d'une publication
     *
     * Remplace l'image précédente. Réservé à l'auteur de la publication.
     *
     * @group Images
     * @urlParam postId integer required Identifiant de la publication. Example: 105
     * @bodyParam image file required Image jpg, jpeg, png ou gif, 2 Mo max.
     * @response 200 scenario="Succès (corps vide)" {}
     * @responseFile 422 scenario="Données invalides" docs/api/responses/validation-error.json
     * @response 403 scenario="Pas l'auteur" {"message": "This action is unauthorized."}
     * @response 404 scenario="Publication introuvable" {"message": "Not Found"}
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function uploadImagePost(UploadImageRequest $request, int $postId): Response
    {
        $this->images->uploadPostImage($this->actorId($request), $postId, $request->uploadedImage());

        return new Response();
    }

    /**
     * Photo de profil
     *
     * Remplace l'image précédente. Réservé à l'utilisateur lui-même.
     *
     * @group Images
     * @urlParam userId integer required Identifiant de l'utilisateur. Example: 12
     * @bodyParam image file required Image jpg, jpeg, png ou gif, 2 Mo max.
     * @response 200 scenario="Succès (corps vide)" {}
     * @responseFile 422 scenario="Données invalides" docs/api/responses/validation-error.json
     * @response 403 scenario="Pas soi-même" {"message": "This action is unauthorized."}
     * @response 404 scenario="Utilisateur introuvable" {"message": "Not Found"}
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function uploadImageUser(UploadImageRequest $request, int $userId): Response
    {
        $this->images->uploadUserImage($this->actorId($request), $userId, $request->uploadedImage());

        return new Response();
    }

    /**
     * Lire une image
     *
     * Route **publique** (ni clé API ni jeton) pour afficher directement les images. `path` est la valeur du champ `image` d'un utilisateur ou d'une publication.
     *
     * @group Images
     * @unauthenticated
     * @urlParam path string required Chemin de l'image. Example: public/posts/105.jpg
     * @response 200 <<binary>> Le fichier image.
     * @response 404 scenario="Image introuvable" {"message": "Not Found"}
     */
    public function getImage(string $path): BinaryFileResponse
    {
        return new BinaryFileResponse($this->images->readablePath($path));
    }
}
