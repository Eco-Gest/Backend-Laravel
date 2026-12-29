<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Requests\Auth\ChangePasswordRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\RequestPasswordResetRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Http\Resources\TokenResource;
use App\Services\Contracts\AuthServiceInterface;
use Illuminate\Http\JsonResponse;

final class AuthenticationController
{
    private const PASSWORD_UPDATED = ['status' => 200, 'message' => 'Password updated successfully.', 'data' => []];

    public function __construct(
        private readonly AuthServiceInterface $auth,
    ) {}

    /**
     * Connexion
     *
     * Échange l'e-mail et le mot de passe contre un jeton d'accès Bearer.
     *
     * @group Authentification
     * @unauthenticated
     * @bodyParam email string required Adresse e-mail du compte. Example: camille_verte@example.com
     * @bodyParam password string required Mot de passe. Example: Ecogest!2026
     * @responseField access_token string Jeton à envoyer dans le header `Authorization: Bearer {access_token}`.
     * @responseField token_type string Toujours `Bearer`.
     * @responseFile 200 docs/api/responses/token.json
     * @response 400 scenario="Identifiants invalides" {"message": "Login information is invalid."}
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     */
    public function login(LoginRequest $request): TokenResource
    {
        return new TokenResource($this->auth->login($request->email(), $request->password()));
    }

    /**
     * Inscription
     *
     * Crée un compte public avec le badge de départ et renvoie directement un jeton d'accès.
     *
     * @group Authentification
     * @unauthenticated
     * @bodyParam email string required Adresse e-mail valide et unique. Example: camille_verte@example.com
     * @bodyParam username string required Pseudo unique, entre 5 et 29 caractères. Example: camille_verte
     * @bodyParam password string required Au moins 8 caractères dont une minuscule, une majuscule, un chiffre et un caractère spécial. Example: Ecogest!2026
     * @responseField access_token string Jeton à envoyer dans le header `Authorization: Bearer {access_token}`.
     * @responseField token_type string Toujours `Bearer`.
     * @responseFile 200 docs/api/responses/token.json
     * @response 400 scenario="E-mail invalide" {"message": "Email format is invalid."}
     * @response 400 scenario="Pseudo invalide" {"message": "Username format is invalid (it musts contain between 5 & 29 characters)."}
     * @response 400 scenario="Mot de passe trop faible" {"message": "Password format is invalid."}
     * @response 409 scenario="E-mail déjà utilisé" {"message": "Email already used."}
     * @response 409 scenario="Pseudo déjà utilisé" {"message": "Username already used."}
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     */
    public function register(RegisterRequest $request): TokenResource
    {
        return new TokenResource($this->auth->register($request->toDto()));
    }

    /**
     * Changer son mot de passe
     *
     * **Attention** : le code HTTP est toujours 200, le résultat est dans le champ `status` du corps (écart E-12).
     *
     * @group Authentification
     * @bodyParam old_password string required Mot de passe actuel. Example: Ecogest!2026
     * @bodyParam new_password string required Nouveau mot de passe, différent de l'actuel, même règle qu'à l'inscription. Example: Ecogest!2027
     * @bodyParam confirm_password string required Identique à `new_password`. Example: Ecogest!2027
     * @responseField status integer 200 en cas de succès, 400 sinon.
     * @responseField message string Message de résultat.
     * @responseFile 200 docs/api/responses/password-result.json
     * @response 200 scenario="Ancien mot de passe incorrect" {"status": 400, "message": "Check your old password.", "data": []}
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     * @response 401 scenario="Jeton absent ou invalide" {"message": "Unauthenticated."}
     */
    public function changePassword(ChangePasswordRequest $request): JsonResponse
    {
        $this->auth->changePassword($request->toDto());

        return new JsonResponse(self::PASSWORD_UPDATED);
    }

    /**
     * Mot de passe oublié : demande
     *
     * Envoie un e-mail contenant un lien de réinitialisation avec un jeton à usage unique.
     *
     * @group Authentification
     * @unauthenticated
     * @bodyParam email string required E-mail du compte. Example: camille_verte@example.com
     * @response 200 {"message": "Email sent to reset password"}
     * @response 404 scenario="Compte introuvable" {"message": "Not Found"}
     * @responseFile 422 scenario="Données invalides" docs/api/responses/validation-error.json
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     */
    public function requestResetPassword(RequestPasswordResetRequest $request): JsonResponse
    {
        $this->auth->requestPasswordReset($request->email());

        return new JsonResponse(['message' => 'Email sent to reset password']);
    }

    /**
     * Mot de passe oublié : réinitialisation
     *
     * Définit un nouveau mot de passe à partir du jeton reçu par e-mail.
     *
     * Le jeton est à usage unique et expire au bout de 60 minutes. **Attention** : le code HTTP est toujours 200, le résultat est dans le champ `status` (écart E-12).
     *
     * @group Authentification
     * @unauthenticated
     * @bodyParam token string required Jeton reçu par e-mail (64 caractères). Example: Zx8Lq0...
     * @bodyParam email string required E-mail du compte. Example: camille_verte@example.com
     * @bodyParam password string required Nouveau mot de passe (même règle qu'à l'inscription). Example: Ecogest!2027
     * @bodyParam confirm_password string required Identique à `password`. Example: Ecogest!2027
     * @responseFile 200 docs/api/responses/password-result.json
     * @response 200 scenario="Jeton invalide ou expiré" {"status": 400, "message": "This password reset token is invalid.", "data": []}
     * @response 404 scenario="Compte introuvable" {"message": "Not Found"}
     * @response 403 scenario="Clé X-API-KEY absente ou invalide" {"message": "Access denied"}
     */
    public function resetPassword(ResetPasswordRequest $request): JsonResponse
    {
        $this->auth->resetPassword($request->toDto());

        return new JsonResponse(self::PASSWORD_UPDATED);
    }
}
