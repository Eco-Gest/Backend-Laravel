<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Social\CommentRequest;
use App\Http\Resources\CommentResource;
use App\Services\Contracts\CommentServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

final class CommentController extends Controller
{
    public function __construct(
        private readonly CommentServiceInterface $comments,
    ) {}

    /**
     * Commenter une publication
     *
     * Notifie tous les participants, sauf l'auteur du commentaire.
     *
     * @group Commentaires
     * @urlParam postId integer required Identifiant de la publication. Example: 105
     * @bodyParam content string required Texte du commentaire. Example: Je te rejoins !
     * @responseFile 200 docs/api/responses/comment.json
     * @response 404 scenario="Publication introuvable" {"message": "Not Found"}
     * @responseFile 422 scenario="Données invalides" docs/api/responses/validation-error.json
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function store(CommentRequest $request, int $postId): CommentResource
    {
        return new CommentResource($this->comments->comment($this->actorId($request), $postId, $request->commentContent()));
    }

    /**
     * Modifier un commentaire
     *
     * Réservé à l'auteur du commentaire.
     *
     * @group Commentaires
     * @urlParam id integer required Identifiant du commentaire. Example: 88
     * @bodyParam content string required Nouveau texte. Example: Je te rejoins dès lundi !
     * @responseFile 200 docs/api/responses/comment.json
     * @response 403 scenario="Pas l'auteur" {"message": "This action is unauthorized."}
     * @response 404 scenario="Commentaire introuvable" {"message": "Not Found"}
     * @responseFile 422 scenario="Données invalides" docs/api/responses/validation-error.json
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function update(CommentRequest $request, int $id): CommentResource
    {
        return new CommentResource($this->comments->update($this->actorId($request), $id, $request->commentContent()));
    }

    /**
     * Supprimer un commentaire
     *
     * Réservé à l'auteur du commentaire.
     *
     * @group Commentaires
     * @urlParam id integer required Identifiant du commentaire. Example: 88
     * @response 200 scenario="Succès (corps vide)" {}
     * @response 403 scenario="Pas l'auteur" {"message": "This action is unauthorized."}
     * @response 404 scenario="Commentaire introuvable" {"message": "Not Found"}
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function destroy(Request $request, int $id): Response
    {
        $this->comments->delete($this->actorId($request), $id);

        return new Response();
    }
}
