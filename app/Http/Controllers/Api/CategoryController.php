<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Resources\CategoryResource;
use App\Services\Contracts\CategoryServiceInterface;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

final class CategoryController
{
    public function __construct(
        private readonly CategoryServiceInterface $categories,
    ) {}

    /**
     * Liste des catégories
     *
     * @group Catégories
     * @responseFile 200 docs/api/responses/categories.json
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function index(): AnonymousResourceCollection
    {
        return CategoryResource::collection($this->categories->all());
    }

    /**
     * Détail d'une catégorie
     *
     * @group Catégories
     * @urlParam id integer required Identifiant. Example: 1
     * @responseFile 200 docs/api/responses/category.json
     * @response 404 scenario="Catégorie introuvable" {"message": "Not Found"}
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function show(int $id): CategoryResource
    {
        return new CategoryResource($this->categories->show($id));
    }
}
