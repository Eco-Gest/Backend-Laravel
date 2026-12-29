<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\LikeResource;
use App\Services\Contracts\LikeServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class LikeController extends Controller
{
    public function __construct(
        private readonly LikeServiceInterface $likes,
    ) {}

    /**
     * Liker une publication
     *
     * Notifie l'auteur de la publication.
     *
     * @group Likes
     * @urlParam postId integer required Identifiant de la publication. Example: 105
     * @responseFile 200 docs/api/responses/like.json
     * @response 400 scenario="Déjà liké" {"error": "Post already liked."}
     * @response 404 scenario="Publication introuvable" {"error": "Post not found."}
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function likePost(Request $request, int $postId): LikeResource
    {
        return new LikeResource($this->likes->like($this->actorId($request), $postId));
    }

    /**
     * Retirer son like
     *
     * @group Likes
     * @urlParam postId integer required Identifiant de la publication. Example: 105
     * @response 200 "like deleted"
     * @response 400 scenario="Pas de like" {"error": "Post not liked."}
     * @response 404 scenario="Publication introuvable" {"error": "Post not found."}
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function unlikePost(Request $request, int $postId): JsonResponse
    {
        $this->likes->unlike($this->actorId($request), $postId);

        return new JsonResponse('like deleted');
    }
}
