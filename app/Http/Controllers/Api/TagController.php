<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Requests\Social\StoreTagRequest;
use App\Http\Resources\TagResource;
use App\Services\Contracts\TagServiceInterface;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

final class TagController
{
    public function __construct(
        private readonly TagServiceInterface $tags,
    ) {}

    /**
     * Liste des tags
     *
     * @group Tags
     * @responseFile 200 docs/api/responses/tags.json
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function index(): AnonymousResourceCollection
    {
        return TagResource::collection($this->tags->all());
    }

    /**
     * Créer un tag
     *
     * Un libellé déjà utilisé renvoie le tag existant.
     *
     * @group Tags
     * @bodyParam tag string required Libellé. Example: compost
     * @responseFile 200 docs/api/responses/tag.json
     * @responseFile 422 scenario="Données invalides" docs/api/responses/validation-error.json
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function store(StoreTagRequest $request): TagResource
    {
        return new TagResource($this->tags->create($request->label()));
    }

    /**
     * Détail d'un tag par son libellé.
     *
     * @hideFromAPIDocumentation
     */
    public function show(string $tag): TagResource
    {
        return new TagResource($this->tags->show($tag));
    }
}
