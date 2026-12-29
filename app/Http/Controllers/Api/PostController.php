<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Post\StorePostRequest;
use App\Http\Requests\Post\UpdatePostRequest;
use App\Http\Resources\PostDetailsResource;
use App\Http\Resources\PostResource;
use App\Services\Contracts\PostServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

final class PostController extends Controller
{
    public function __construct(
        private readonly PostServiceInterface $posts,
    ) {}

    /**
     * Fil d'actualité
     *
     * Publications de la plus récente à la plus ancienne, 8 par page. Les publications non visibles (compte privé non suivi, blocage) sont retirées : une page peut contenir moins de 8 éléments.
     *
     * @group Publications
     * @queryParam page integer Numéro de page, à partir de 1. Example: 1
     * @responseField type string `action` (geste réalisé) ou `challenge` (défi sur une période).
     * @responseField level string `easy` (10 pts/jour), `medium` (20) ou `hard` (30).
     * @responseField user_post_participation object[] Participants, avec l'utilisateur dans `users`.
     * @responseField like object[] Likes.
     * @responseField comment object[] Commentaires, avec leur auteur dans `users`.
     * @responseField user object Auteur (null s'il a supprimé son compte), avec son badge.
     * @responseFile 200 docs/api/responses/posts.json
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        return PostDetailsResource::collection($this->posts->feed($this->actorId($request), $request->integer('page', 1)));
    }

    /**
     * Créer une publication
     *
     * L'auteur devient participant. Une **action** rapporte ses points immédiatement ; un **défi** rapporte ses points quand le participant le termine.
     *
     * @group Publications
     * @bodyParam category_id integer required Catégorie existante. Example: 1
     * @bodyParam type string required `action` ou `challenge`. Example: challenge
     * @bodyParam level string required `easy`, `medium` ou `hard`. Example: medium
     * @bodyParam title string Titre (255 caractères max). Example: Une semaine sans voiture
     * @bodyParam description string Description. Example: Je vais au travail à vélo toute la semaine.
     * @bodyParam position string Localisation (255 caractères max). Example: Lyon
     * @bodyParam start_date string Date de début (YYYY-MM-DD). Obligatoire pour un défi. Example: 2026-11-03
     * @bodyParam end_date string Date de fin (YYYY-MM-DD), postérieure ou égale à `start_date`. Obligatoire pour un défi. Example: 2026-11-09
     * @bodyParam tags object[] Tags ; créés s'ils n'existent pas.
     * @bodyParam tags[].label string required Libellé du tag. Example: velo
     * @responseFile 200 docs/api/responses/post-created.json
     * @response 400 scenario="Défi sans dates" {"error": "Start date or end date can not be null."}
     * @response 404 scenario="Catégorie introuvable" {"error": "Category not found."}
     * @responseFile 422 scenario="Données invalides" docs/api/responses/validation-error.json
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function store(StorePostRequest $request): PostResource
    {
        return new PostResource($this->posts->create($request->toDto()));
    }

    /**
     * Détail d'une publication
     *
     * @group Publications
     * @urlParam id integer required Identifiant de la publication. Example: 105
     * @responseField type string `action` (geste réalisé) ou `challenge` (défi sur une période).
     * @responseField level string `easy` (10 pts/jour), `medium` (20) ou `hard` (30).
     * @responseField user_post_participation object[] Participants, avec l'utilisateur dans `users`.
     * @responseField like object[] Likes.
     * @responseField comment object[] Commentaires, avec leur auteur dans `users`.
     * @responseField user object Auteur (null s'il a supprimé son compte), avec son badge.
     * @responseFile 200 docs/api/responses/post.json
     * @response 403 scenario="Compte privé non suivi ou utilisateur bloqué" {"message": "This action is unauthorized."}
     * @response 404 scenario="Publication introuvable" {"message": "Not Found"}
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function show(Request $request, int $id): PostDetailsResource
    {
        return new PostDetailsResource($this->posts->show($this->actorId($request), $id));
    }

    /**
     * Modifier une publication
     *
     * Réservé à l'auteur, et seulement tant que personne d'autre ne participe. Pour une action, les points de l'auteur sont recalculés. Les tags envoyés remplacent les tags existants.
     *
     * @group Publications
     * @urlParam id integer required Identifiant de la publication. Example: 105
     * @bodyParam category_id integer required Catégorie existante. Example: 1
     * @bodyParam type string `action` ou `challenge`. Example: challenge
     * @bodyParam level string `easy`, `medium` ou `hard`. Example: hard
     * @bodyParam title string Titre (255 caractères max). Example: Deux semaines sans voiture
     * @bodyParam description string Description. Example: Je prolonge le défi.
     * @bodyParam image string Ne pas utiliser : passer par `POST /api/posts/{postId}/uploadImage`. No-example
     * @bodyParam position string Localisation. Example: Lyon
     * @bodyParam start_date string Date de début (YYYY-MM-DD). Example: 2026-11-03
     * @bodyParam end_date string Date de fin (YYYY-MM-DD). Example: 2026-11-16
     * @bodyParam tags object[] Nouvelle liste complète de tags.
     * @bodyParam tags[].label string required Libellé du tag. Example: velo
     * @responseFile 200 docs/api/responses/post-created.json
     * @response 400 scenario="Défi sans dates" {"error": "Start date or end date can not be null."}
     * @response 403 scenario="Pas l'auteur" {"message": "This action is unauthorized."}
     * @response 404 scenario="Publication ou catégorie introuvable" {"message": "Not Found"}
     * @response 409 scenario="Publication avec participants" {"error": "You can not update a post with participants."}
     * @responseFile 422 scenario="Données invalides" docs/api/responses/validation-error.json
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function update(UpdatePostRequest $request, int $id): PostResource
    {
        return new PostResource($this->posts->update($request->toDto($id)));
    }

    /**
     * Supprimer une publication
     *
     * Réservé à l'auteur. Supprime aussi likes, commentaires et participations.
     *
     * @group Publications
     * @urlParam id integer required Identifiant de la publication. Example: 105
     * @response 200 scenario="Succès (corps vide)" {}
     * @response 403 scenario="Pas l'auteur" {"message": "This action is unauthorized."}
     * @response 404 scenario="Publication introuvable" {"message": "Not Found"}
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function destroy(Request $request, int $id): Response
    {
        $this->posts->delete($this->actorId($request), $id);

        return new Response();
    }

    /**
     * Publications par tag
     *
     * Publications portant exactement ce tag.
     *
     * @group Publications
     * @urlParam tag string required Libellé exact du tag. Example: velo
     * @responseFile 200 docs/api/responses/posts.json
     * @response 404 scenario="Tag introuvable" {"error": "Tag not found."}
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function getPostsByTag(Request $request, string $tag): AnonymousResourceCollection|JsonResponse
    {
        $posts = $this->posts->getPostsByTag($tag, $this->actorId($request));

        return $posts === null
            ? new JsonResponse(['error' => 'Tag not found.'], 404)
            : PostDetailsResource::collection($posts);
    }
}
