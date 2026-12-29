<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Requests\User\SubmitReportRequest;
use App\Services\Contracts\ReportServiceInterface;
use Illuminate\Http\JsonResponse;

final class ReportController
{
    public function __construct(
        private readonly ReportServiceInterface $reports,
    ) {}

    /**
     * Signaler une publication
     *
     * Envoie un e-mail à l'équipe de modération. Rien n'est enregistré.
     *
     * @group Signalement
     * @bodyParam ID integer required Identifiant de la publication signalée. Example: 105
     * @bodyParam title string required Titre de la publication. Example: Une semaine sans voiture
     * @bodyParam authorID integer required Identifiant de l'auteur de la publication. Example: 12
     * @bodyParam result string required Motif du signalement. Example: Contenu inapproprié
     * @bodyParam content string Précisions. Example: Propos insultants dans la description.
     * @response 200 {"message": "Formulaire soumis avec succès"}
     * @responseFile 422 scenario="Données invalides" docs/api/responses/validation-error.json
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function submitReport(SubmitReportRequest $request): JsonResponse
    {
        $this->reports->submit($request->toDto());

        return new JsonResponse(['message' => 'Formulaire soumis avec succès']);
    }
}
