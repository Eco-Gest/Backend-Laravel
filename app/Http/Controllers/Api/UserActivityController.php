<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ParticipationResource;
use App\Http\Resources\PostDetailsResource;
use App\Services\Contracts\UserActivityServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

/** Historique d'un utilisateur : participations, actions et défis. */
final class UserActivityController extends Controller
{
    public function __construct(
        private readonly UserActivityServiceInterface $activity,
    ) {}

    /**
     * Participations d'un utilisateur
     *
     * Toutes les participations (actions et défis) avec la publication associée (`posts`).
     *
     * @group Utilisateurs
     * @urlParam userId integer required Identifiant de l'utilisateur. Example: 12
     * @responseFile 200 docs/api/responses/user-participations.json
     * @response 403 scenario="Compte privé non suivi ou utilisateur bloqué" {"message": "This action is unauthorized."}
     * @response 404 scenario="Utilisateur introuvable" {"message": "Not Found"}
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function getPostsByUser(Request $request, int $userId): AnonymousResourceCollection
    {
        return ParticipationResource::collection($this->activity->participations($this->actorId($request), $userId));
    }

    /**
     * Défis terminés d'un utilisateur
     *
     * Défis auxquels l'utilisateur a participé et qu'il a terminés.
     *
     * @group Utilisateurs
     * @urlParam userId integer required Identifiant de l'utilisateur. Example: 12
     * @responseFile 200 docs/api/responses/posts.json
     * @response 403 scenario="Compte privé non suivi ou utilisateur bloqué" {"message": "This action is unauthorized."}
     * @response 404 scenario="Utilisateur introuvable" {"message": "Not Found"}
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function getPostsByUserCompleted(Request $request, int $userId): AnonymousResourceCollection
    {
        return PostDetailsResource::collection($this->activity->completedChallenges($this->actorId($request), $userId));
    }

    /**
     * Défis abandonnés d'un utilisateur
     *
     * Défis non terminés dont la date de fin est passée. **⚠️ Écart E-05** : renvoie actuellement toujours une liste vide.
     *
     * @group Utilisateurs
     * @urlParam userId integer required Identifiant de l'utilisateur. Example: 12
     * @responseFile 200 docs/api/responses/posts.json
     * @response 403 scenario="Compte privé non suivi ou utilisateur bloqué" {"message": "This action is unauthorized."}
     * @response 404 scenario="Utilisateur introuvable" {"message": "Not Found"}
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function getPostsByUserAbandoned(Request $request, int $userId): AnonymousResourceCollection
    {
        return PostDetailsResource::collection($this->activity->abandonedChallenges($this->actorId($request), $userId));
    }

    /**
     * Défis en cours d'un utilisateur
     *
     * Défis non terminés. Écart E-05 : inclut aussi les défis futurs et expirés.
     *
     * @group Utilisateurs
     * @urlParam userId integer required Identifiant de l'utilisateur. Example: 12
     * @responseFile 200 docs/api/responses/posts.json
     * @response 403 scenario="Compte privé non suivi ou utilisateur bloqué" {"message": "This action is unauthorized."}
     * @response 404 scenario="Utilisateur introuvable" {"message": "Not Found"}
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function getPostsByUserInProgress(Request $request, int $userId): AnonymousResourceCollection
    {
        return PostDetailsResource::collection($this->activity->challengesInProgress($this->actorId($request), $userId));
    }

    /**
     * Défis à venir d'un utilisateur
     *
     * Défis non terminés dont la date de début est future.
     *
     * @group Utilisateurs
     * @urlParam userId integer required Identifiant de l'utilisateur. Example: 12
     * @responseFile 200 docs/api/responses/posts.json
     * @response 403 scenario="Compte privé non suivi ou utilisateur bloqué" {"message": "This action is unauthorized."}
     * @response 404 scenario="Utilisateur introuvable" {"message": "Not Found"}
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function getPostsByUserNext(Request $request, int $userId): AnonymousResourceCollection
    {
        return PostDetailsResource::collection($this->activity->nextChallenges($this->actorId($request), $userId));
    }

    /**
     * Actions d'un utilisateur
     *
     * Actions (gestes) réalisées par l'utilisateur.
     *
     * @group Utilisateurs
     * @urlParam userId integer required Identifiant de l'utilisateur. Example: 12
     * @responseFile 200 docs/api/responses/posts.json
     * @response 403 scenario="Compte privé non suivi ou utilisateur bloqué" {"message": "This action is unauthorized."}
     * @response 404 scenario="Utilisateur introuvable" {"message": "Not Found"}
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function getUserActions(Request $request, int $userId): AnonymousResourceCollection
    {
        return PostDetailsResource::collection($this->activity->actions($this->actorId($request), $userId));
    }
}
