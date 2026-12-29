<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\UpdateProfileRequest;
use App\Http\Resources\UserProfileResource;
use App\Http\Resources\UserResource;
use App\Services\Contracts\UserServiceInterface;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

final class UserController extends Controller
{
    public function __construct(
        private readonly UserServiceInterface $users,
    ) {}

    /**
     * Mon profil
     *
     * Profil complet de l'utilisateur connecté : badge, trophées, participations, abonnés, abonnements et total de points.
     *
     * @group Profil
     * @responseField total_point integer Somme des points gagnés dans toutes les catégories.
     * @responseField follower object[] Abonnements dont je suis la cible (mes abonnés), avec l'utilisateur `follower`.
     * @responseField following object[] Mes abonnements, avec l'utilisateur `following`.
     * @responseFile 200 docs/api/responses/me.json
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function getUserData(Request $request): UserProfileResource
    {
        return new UserProfileResource($this->users->myProfile($this->actorId($request)));
    }

    /**
     * Profil d'un utilisateur
     *
     * Pseudo, badge et total de points sont toujours renvoyés. Trophées, participations, abonnés et abonnements sont des listes vides si le compte est privé et non suivi, ou en cas de blocage.
     *
     * @group Utilisateurs
     * @urlParam userId integer required Identifiant de l'utilisateur. Example: 12
     * @responseFile 200 docs/api/responses/user-profile.json
     * @response 404 scenario="Utilisateur introuvable" {"message": "Not Found"}
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function show(Request $request, int $userId): UserProfileResource
    {
        return new UserProfileResource($this->users->profile($this->actorId($request), $userId));
    }

    /**
     * Modifier mon profil
     *
     * Tous les champs sont optionnels ; seuls les champs envoyés sont modifiés.
     *
     * @group Profil
     * @bodyParam email string E-mail. Example: camille@example.com
     * @bodyParam username string Pseudo (255 caractères max). Example: camille_verte
     * @bodyParam badge_id integer Ignoré : le badge est calculé par le serveur (écart E-09). Example: 2
     * @bodyParam birthdate string Date de naissance (YYYY-MM-DD). Example: 1995-04-18
     * @bodyParam biography string Biographie. Example: Zéro déchet depuis 2020.
     * @bodyParam position string Localisation (255 caractères max). Example: Lyon
     * @bodyParam is_private boolean `true` pour un compte privé : le contenu n'est visible que par les abonnés approuvés. Example: false
     * @responseFile 200 docs/api/responses/user.json
     * @responseFile 422 scenario="Données invalides" docs/api/responses/validation-error.json
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function update(UpdateProfileRequest $request): UserResource
    {
        return new UserResource($this->users->updateProfile($request->toDto()));
    }

    /**
     * Supprimer mon compte
     *
     * Supprime le compte et ses actions. Les défis créés et les commentaires sont conservés sans auteur.
     *
     * @group Profil
     * @response 200 scenario="Succès (corps vide)" {}
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function destroy(Request $request): Response
    {
        $this->users->deleteAccount($this->actorId($request));

        return new Response();
    }
}
