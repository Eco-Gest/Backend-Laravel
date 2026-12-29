<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\RelationResource;
use App\Services\Contracts\RelationServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class UsersRelationController extends Controller
{
    public function __construct(
        private readonly RelationServiceInterface $relations,
    ) {}

    /**
     * Suivre
     *
     * Compte public : l'abonnement est immédiat (`approved`). Compte privé : une demande est créée (`pending`), à accepter par l'utilisateur. Il est notifié dans les deux cas.
     *
     * @group Abonnements et blocage
     * @urlParam userId integer required Identifiant de l'autre utilisateur. Example: 27
     * @responseFile 200 scenario="Compte public" docs/api/responses/relation-approved.json
     * @responseFile 200 scenario="Compte privé" docs/api/responses/relation-pending.json
     * @response 400 scenario="Demande déjà faite" {"error": "User subcription is already approved or is pending."}
     * @response 400 scenario="Soi-même" {"error": "Impossible to subscribe to yourself"}
     * @response 400 scenario="Utilisateur bloqué par moi" {"error": "Unblock the user before subscribing."}
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function subscribe(Request $request, int $userId): RelationResource
    {
        return new RelationResource($this->relations->subscribe($this->actorId($request), $userId));
    }

    /**
     * Se désabonner
     *
     * @group Abonnements et blocage
     * @urlParam userId integer required Identifiant de l'autre utilisateur. Example: 27
     * @response 200 "User unfollowed"
     * @response 404 scenario="Pas abonné" {"error": "Subscription not found."}
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function unSubscribe(Request $request, int $userId): JsonResponse
    {
        $this->relations->unsubscribe($this->actorId($request), $userId);

        return new JsonResponse('User unfollowed');
    }

    /**
     * Accepter une demande
     *
     * La demande de `userId` passe à `approved`.
     *
     * @group Abonnements et blocage
     * @urlParam userId integer required Utilisateur qui a fait la demande. Example: 27
     * @responseFile 200 docs/api/responses/relation-approved.json
     * @response 404 scenario="Demande introuvable" {"message": "Not Found"}
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function acceptSubscriptionRequest(Request $request, int $userId): RelationResource
    {
        return new RelationResource($this->relations->acceptRequest($this->actorId($request), $userId));
    }

    /**
     * Annuler ma demande
     *
     * @group Abonnements et blocage
     * @urlParam userId integer required Identifiant de l'autre utilisateur. Example: 27
     * @response 200 "Subscription request canceled"
     * @response 404 scenario="Demande introuvable" {"message": "Not Found"}
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function cancelSubscriptionRequest(Request $request, int $userId): JsonResponse
    {
        $this->relations->cancelRequest($this->actorId($request), $userId);

        return new JsonResponse('Subscription request canceled');
    }

    /**
     * Refuser une demande
     *
     * @group Abonnements et blocage
     * @urlParam userId integer required Utilisateur qui a fait la demande. Example: 27
     * @response 200 "Subscription request declined"
     * @response 404 scenario="Demande introuvable" {"error": "Subscription request not found."}
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function declineSubscriptionRequest(Request $request, int $userId): JsonResponse
    {
        $this->relations->declineRequest($this->actorId($request), $userId);

        return new JsonResponse('Subscription request declined');
    }

    /**
     * Retirer un abonné
     *
     * @group Abonnements et blocage
     * @urlParam userId integer required Abonné à retirer. Example: 27
     * @response 200 "Followed removed"
     * @response 404 scenario="Abonnement introuvable" {"message": "Not Found"}
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function removeFollower(Request $request, int $userId): JsonResponse
    {
        $this->relations->removeFollower($this->actorId($request), $userId);

        return new JsonResponse('Followed removed');
    }

    /**
     * Bloquer un utilisateur
     *
     * Les deux utilisateurs ne voient plus le contenu l'un de l'autre ; l'abonnement de l'utilisateur bloqué est supprimé.
     *
     * @group Abonnements et blocage
     * @urlParam userId integer required Identifiant de l'autre utilisateur. Example: 27
     * @response 200 "User blocked successfully"
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function blockUser(Request $request, int $userId): JsonResponse
    {
        $this->relations->block($this->actorId($request), $userId);

        return new JsonResponse('User blocked successfully');
    }

    /**
     * Débloquer un utilisateur
     *
     * @group Abonnements et blocage
     * @urlParam userId integer required Identifiant de l'autre utilisateur. Example: 27
     * @response 200 "User unblocked successfully"
     * @response 404 scenario="Blocage introuvable" {"message": "Not Found"}
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function unblockUser(Request $request, int $userId): JsonResponse
    {
        $this->relations->unblock($this->actorId($request), $userId);

        return new JsonResponse('User unblocked successfully');
    }
}
