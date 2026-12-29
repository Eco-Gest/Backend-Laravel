<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Post\ParticipationRequest;
use App\Http\Resources\ParticipationResource;
use App\Services\Contracts\ParticipationServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

final class UserPostParticipationController extends Controller
{
    public function __construct(
        private readonly ParticipationServiceInterface $participations,
    ) {}

    /**
     * Participants d'une publication
     *
     * @group Participations
     * @urlParam postId integer required Identifiant de la publication. Example: 105
     * @responseFile 200 docs/api/responses/participants.json
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function getParticipantsByPostId(int $postId): AnonymousResourceCollection
    {
        return ParticipationResource::collection($this->participations->participants($postId));
    }

    /**
     * Rejoindre un défi
     *
     * Crée une participation non terminée pour l'utilisateur connecté.
     *
     * @group Participations
     * @urlParam postId integer required Identifiant de la publication. Example: 105
     * @responseFile 200 docs/api/responses/participation.json
     * @response 400 scenario="Déjà participant" {"error": "User already participate to this post."}
     * @response 404 scenario="Publication introuvable" {"error": "Post not found."}
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function store(ParticipationRequest $request, int $postId): ParticipationResource
    {
        return new ParticipationResource($this->participations->join($this->actorId($request), $postId));
    }

    /**
     * Modifier ma participation
     *
     * Change l'état terminé / non terminé **sans attribuer de points**. Pour terminer un défi et gagner les points, utiliser `PATCH /api/posts/{postId}/participants/completed` (écart E-07).
     *
     * @group Participations
     * @urlParam postId integer required Identifiant de la publication. Example: 105
     * @bodyParam is_completed boolean État de la participation. Example: false
     * @responseFile 200 docs/api/responses/participation.json
     * @response 404 scenario="Participation introuvable" {"message": "Not Found"}
     * @responseFile 422 scenario="Données invalides" docs/api/responses/validation-error.json
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function update(ParticipationRequest $request, int $postId): ParticipationResource
    {
        return new ParticipationResource(
            $this->participations->updateMine($this->actorId($request), $postId, $request->isCompleted()),
        );
    }

    /**
     * Quitter un défi
     *
     * Supprime la participation de l'utilisateur `userId` (attendu : soi-même, écart E-07).
     *
     * @group Participations
     * @urlParam postId integer required Identifiant de la publication. Example: 105
     * @urlParam userId integer required Identifiant de l'utilisateur. Example: 12
     * @response 200 scenario="Succès (corps vide)" {}
     * @response 404 scenario="Participation introuvable" {"message": "Not Found"}
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function destroy(Request $request, int $postId, int $userId): Response
    {
        $this->participations->leave($this->actorId($request), $postId, $userId);

        return new Response();
    }

    /**
     * Terminer un défi
     *
     * Marque ma participation comme terminée, m'attribue les points du défi (niveau × nombre de jours) et recalcule mon badge. **Écart E-07** : pas de protection contre un double appel.
     *
     * @group Participations
     * @urlParam postId integer required Identifiant de la publication. Example: 105
     * @responseFile 200 docs/api/responses/participation.json
     * @response 404 scenario="Participation ou publication introuvable" {"message": "Not Found"}
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function endChallenge(Request $request, int $postId): ParticipationResource
    {
        return new ParticipationResource($this->participations->endChallenge($this->actorId($request), $postId));
    }
}
