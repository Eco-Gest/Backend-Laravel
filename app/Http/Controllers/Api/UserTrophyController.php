<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\TrophyResource;
use App\Services\Contracts\TrophyServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

final class UserTrophyController extends Controller
{
    public function __construct(
        private readonly TrophyServiceInterface $trophies,
    ) {}

    /**
     * Trophées d'un utilisateur
     *
     * Un trophée est gagné tous les 250 points dans une catégorie.
     *
     * @group Gamification
     * @urlParam userId integer required Identifiant de l'utilisateur. Example: 12
     * @responseFile 200 docs/api/responses/trophies.json
     * @response 400 scenario="Compte privé non suivi" {"error": "User private"}
     * @response 404 scenario="Utilisateur introuvable" {"message": "Not Found"}
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function index(Request $request, int $userId): AnonymousResourceCollection
    {
        return TrophyResource::collection($this->trophies->trophiesOf($this->actorId($request), $userId));
    }

    /**
     * Trophée d'une catégorie
     *
     * @group Gamification
     * @urlParam userId integer required Identifiant de l'utilisateur. Example: 12
     * @urlParam id integer required Identifiant de la catégorie. Example: 1
     * @responseFile 200 docs/api/responses/trophy.json
     * @response 400 scenario="Compte privé non suivi" {"error": "User private"}
     * @response 404 scenario="Aucun trophée" {"error": "Trophy not found."}
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function show(Request $request, int $userId, int $categoryId): TrophyResource
    {
        return new TrophyResource($this->trophies->trophyInCategory($this->actorId($request), $userId, $categoryId));
    }
}
