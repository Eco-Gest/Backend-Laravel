<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\SearchResource;
use App\Services\Contracts\SearchServiceInterface;
use Illuminate\Http\Request;

final class SearchController extends Controller
{
    public function __construct(
        private readonly SearchServiceInterface $search,
    ) {}

    /**
     * Rechercher
     *
     * Utilisateurs dont le pseudo ou l'e-mail contient `q` (10 max) et publications dont le titre, la description ou un tag contient `q`. Recherche insensible à la casse. Les publications non visibles sont exclues.
     *
     * @group Recherche
     * @urlParam q string required Texte recherché. Example: velo
     * @responseFile 200 docs/api/responses/search.json
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function getResult(Request $request, string $query): SearchResource
    {
        return new SearchResource($this->search->search($this->actorId($request), $query));
    }
}
