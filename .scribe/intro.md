# Introduction

API REST du réseau social EcoGest : gestes et défis écologiques, communauté, gamification.

<aside>
    <strong>Base URL</strong>: <code>http://localhost</code>
</aside>

    Cette documentation est le **contrat d'interface** de l'API EcoGest : pour chaque route, les données attendues en entrée et renvoyées en sortie.

    ## Authentification

    Deux niveaux de sécurité se cumulent :

    | Mécanisme | Header | Routes concernées |
    | --- | --- | --- |
    | Clé applicative | `X-API-KEY: {API_KEY}` | Toutes les routes `/api`, sauf `GET /api/image/{path}`. Sans clé valide : **403 Access denied**. |
    | Jeton utilisateur (Laravel Sanctum) | `Authorization: Bearer {ACCESS_TOKEN}` | Toutes les routes, sauf inscription, connexion, mot de passe oublié et lecture d'images. Sans jeton valide : **401 Unauthenticated**. |

    La clé applicative est fournie aux clients officiels (application mobile, front web). Le jeton est obtenu à la connexion ou à l'inscription.

    ## Conventions

    - Corps des requêtes et réponses en JSON, sauf l'envoi d'images (`multipart/form-data`).
    - Erreurs : `{"error": "..."}` ou `{"message": "..."}` avec le code HTTP adapté (400, 401, 403, 404, 409, 422).
    - Erreurs de validation Laravel : **422** avec `{"message": "...", "errors": {"champ": ["..."]}}`.
    - Dates au format `YYYY-MM-DD`, horodatages au format ISO 8601.

    Les règles métier sont décrites dans les [spécifications fonctionnelles](https://github.com/AugustinSeguin/ecogest-api/blob/develop/docs/functionnal-spec/spec.md).

