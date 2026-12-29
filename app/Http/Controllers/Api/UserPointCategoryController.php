<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryPointsResource;
use App\Services\Contracts\CategoryPointsServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

final class UserPointCategoryController extends Controller
{
    public function __construct(
        private readonly CategoryPointsServiceInterface $points,
    ) {}

    /**
     * Points par catégorie
     *
     * `total_point` : cumul des points de la catégorie. `current_point` : points vers le prochain trophée (un trophée tous les 250).
     *
     * @group Gamification
     * @urlParam userId integer required Identifiant de l'utilisateur. Example: 12
     * @responseFile 200 docs/api/responses/categories-points.json
     * @response 400 scenario="Compte privé non suivi" {"error": "User private"}
     * @response 404 scenario="Utilisateur introuvable" {"message": "Not Found"}
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function index(Request $request, int $userId): AnonymousResourceCollection
    {
        return CategoryPointsResource::collection($this->points->pointsOf($this->actorId($request), $userId));
    }

    /**
     * Points dans une catégorie
     *
     * @group Gamification
     * @urlParam userId integer required Identifiant de l'utilisateur. Example: 12
     * @urlParam id integer required Identifiant de la catégorie. Example: 1
     * @responseFile 200 docs/api/responses/category-points.json
     * @response 400 scenario="Compte privé non suivi" {"error": "User private"}
     * @response 404 scenario="Aucun point dans la catégorie" {"error": "User point category not found."}
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function show(Request $request, int $userId, int $categoryId): CategoryPointsResource
    {
        return new CategoryPointsResource($this->points->pointsInCategory($this->actorId($request), $userId, $categoryId));
    }
}
