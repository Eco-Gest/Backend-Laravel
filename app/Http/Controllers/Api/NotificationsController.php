<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\NotificationResource;
use App\Services\Contracts\NotificationServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

final class NotificationsController extends Controller
{
    public function __construct(
        private readonly NotificationServiceInterface $notifications,
    ) {}

    /**
     * Mes notifications
     *
     * Likes, commentaires et demandes d'abonnement reçus. `title` est le texte prêt à afficher ; `notification.read_at` vaut null si elle n'a pas été lue.
     *
     * @group Notifications
     * @responseFile 200 docs/api/responses/notifications.json
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        return NotificationResource::collection($this->notifications->forUser($this->actorId($request)));
    }
}
