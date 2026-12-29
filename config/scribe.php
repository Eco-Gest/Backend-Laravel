<?php

declare(strict_types=1);

use Knuckles\Scribe\Config\AuthIn;
use Knuckles\Scribe\Config\Defaults;

use function Knuckles\Scribe\Config\removeStrategies;

use Knuckles\Scribe\Extracting\Strategies;

// Documentation de l'API générée par Scribe 5 — voir docs/api/README.md
// Régénérer avec `make api-doc` (dans le conteneur app).

// Scribe est une dépendance de développement : en production (composer install --no-dev),
// ses classes n'existent pas et ce fichier ne doit pas empêcher l'application de démarrer.
if (! class_exists(Defaults::class)) {
    return [];
}

return [
    'title' => 'EcoGest API',

    'description' => 'API REST du réseau social EcoGest : gestes et défis écologiques, communauté, gamification.',

    'intro_text' => <<<'INTRO'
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
        INTRO,

    // Pas d'URL de base imposée : docs/api/build.php fixe le serveur dans la spec OpenAPI
    'base_url' => null,

    'routes' => [
        [
            'match' => [
                'prefixes' => ['api/*'],
                'domains' => ['*'],
            ],
            'include' => [],
            'exclude' => [],
        ],
    ],

    'type' => 'laravel',

    'theme' => 'default',

    'static' => [
        'output_path' => 'public/docs',
    ],

    'laravel' => [
        'add_routes' => true,
        'docs_url' => '/api-doc',
        'assets_directory' => null,
        // La page de documentation exige la clé applicative, sauf sur un poste de développement
        'middleware' => env('APP_ENV') === 'local' ? [] : ['api_key'],
    ],

    'external' => [
        'html_attributes' => [],
    ],

    'try_it_out' => [
        'enabled' => true,
        'base_url' => null,
        'use_csrf' => false,
        'csrf_url' => '/sanctum/csrf-cookie',
    ],

    'auth' => [
        'enabled' => true,
        // Toutes les routes exigent un jeton, sauf celles annotées @unauthenticated
        'default' => true,
        'in' => AuthIn::BEARER->value,
        'name' => 'Authorization',
        'use_value' => env('SCRIBE_AUTH_KEY'),
        'placeholder' => '{ACCESS_TOKEN}',
        'extra_info' => 'Récupérez un jeton avec <code>POST /api/login</code> ou <code>POST /api/register</code> (champ <code>access_token</code>), puis envoyez-le dans le header <code>Authorization: Bearer {ACCESS_TOKEN}</code>.',
    ],

    'example_languages' => [
        'bash',
        'javascript',
        'php',
    ],

    'postman' => [
        'enabled' => true,
        'overrides' => [],
    ],

    'openapi' => [
        'enabled' => true,
        'version' => '3.0.3',
        'overrides' => [
            'info.version' => '1.0.0',
        ],
        'generators' => [],
    ],

    'groups' => [
        'default' => 'Divers',
        'order' => [
            'Authentification',
            'Profil',
            'Utilisateurs',
            'Publications',
            'Participations',
            'Likes',
            'Commentaires',
            'Abonnements et blocage',
            'Recherche',
            'Gamification',
            'Catégories',
            'Tags',
            'Notifications',
            'Signalement',
            'Images',
        ],
    ],

    'logo' => false,

    'last_updated' => 'Last updated: {date:F j, Y}',

    'examples' => [
        // Exemples reproductibles : le contrat ne change que si le code change
        'faker_seed' => 2026,
        'models_source' => ['factoryCreate', 'factoryMake', 'databaseFirst'],
    ],

    'strategies' => [
        'metadata' => [
            ...Defaults::METADATA_STRATEGIES,
        ],
        'headers' => [
            ...Defaults::HEADERS_STRATEGIES,
            // Toutes les routes /api sauf la lecture d'images : JSON + clé applicative (middleware CheckApiKey)
            Strategies\StaticData::withSettings(
                except: ['GET api/image/*'],
                data: [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                    'X-API-KEY' => '{API_KEY}',
                ],
            ),
            // Lecture d'images : route publique, sans clé applicative
            Strategies\StaticData::withSettings(
                only: ['GET api/image/*'],
                data: [
                    'Accept' => 'image/*',
                ],
            ),
        ],
        'urlParameters' => [
            ...Defaults::URL_PARAMETERS_STRATEGIES,
        ],
        'queryParameters' => [
            ...Defaults::QUERY_PARAMETERS_STRATEGIES,
        ],
        'bodyParameters' => [
            ...Defaults::BODY_PARAMETERS_STRATEGIES,
            // Scribe tire au hasard (Random\Randomizer, non initialisable) l'exemple des booléens déduits
            // des règles de validation : on fixe celui-ci pour que le contrat soit reproductible.
            Strategies\StaticData::withSettings(
                only: ['POST api/posts/{postId}/participants'],
                data: [
                    'is_completed' => [
                        'name' => 'is_completed',
                        'type' => 'boolean',
                        'description' => 'Ignoré : une participation commence toujours non terminée.',
                        'required' => false,
                        'example' => false,
                    ],
                ],
            ),
        ],
        // Pas d'appels réels à l'API : les réponses documentées viennent des annotations
        // (@response / @responseFile) et constituent le contrat attendu.
        'responses' => removeStrategies(
            Defaults::RESPONSES_STRATEGIES,
            [Strategies\Responses\ResponseCalls::class],
        ),
        'responseFields' => [
            ...Defaults::RESPONSE_FIELDS_STRATEGIES,
        ],
    ],

    // Aucune transaction : aucun appel réel n'est fait pendant la génération
    'database_connections_to_transact' => [],

    'fractal' => [
        'serializer' => null,
    ],
];
