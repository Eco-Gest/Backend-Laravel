# Contrat d'API — EcoGest

Le contrat de l'API est décrit au format **OpenAPI 3.0** : pour chaque route, les données
attendues en entrée, les réponses par code HTTP et l'authentification requise.

| Fichier | Contenu |
| --- | --- |
| [`openapi.yaml`](openapi.yaml) | **Contrat de référence** (OpenAPI 3.0.3) |
| [`postman_collection.json`](postman_collection.json) | Collection Postman générée depuis les mêmes annotations |
| [`responses/`](responses) | Exemples de réponses JSON réutilisés par les annotations |
| [`build.php`](build.php) | Post-traitement de la spec générée par Scribe (voir plus bas) |

> Ces fichiers sont **générés** : ne pas les modifier à la main. On modifie les annotations des
> contrôleurs, puis on régénère.

## Authentification

| Schéma OpenAPI | Header | Routes |
| --- | --- | --- |
| `apiKey` | `X-API-KEY: <clé applicative>` | Toutes les routes `/api` sauf `GET /api/image/{path}` |
| `bearerAuth` | `Authorization: Bearer <access_token>` | Toutes les routes sauf inscription, connexion, mot de passe oublié et lecture d'images |

Le jeton est renvoyé par `POST /api/login` et `POST /api/register` (champ `access_token`).

## Consulter la documentation

- **Sur l'API** : `http://localhost:8080/api-doc` (page HTML générée par Scribe, avec « Try it out »).
  Libre d'accès si `APP_ENV=local`. Ailleurs, elle est protégée par la clé API : envoyer le header `X-API-KEY`.
- **Dans GitHub** : ouvrir `openapi.yaml` dans [Swagger Editor](https://editor.swagger.io)
  (File → Import file) ou [Redocly](https://redocly.github.io/redoc/).
- **Dans Postman** : Import → `postman_collection.json` ou `openapi.yaml`.

## Comment c'est généré

Approche **code-first** avec [Scribe](https://scribe.knuckles.wtf/laravel/) (déjà installé) :

1. Chaque méthode de contrôleur porte un docblock d'annotations. Les paramètres d'entrée sont aussi
   déduits des règles des Form Requests (`app/Http/Requests`) : l'ordre des règles fixe l'ordre des
   paramètres dans le contrat.

   | Annotation | Rôle |
   | --- | --- |
   | `@group` | Section de la doc (Publications, Profil…) |
   | `@unauthenticated` | Route sans jeton Bearer (le jeton est requis par défaut) |
   | `@urlParam`, `@queryParam`, `@bodyParam` | Entrées : type, obligatoire ou non, description, exemple |
   | `@response`, `@responseFile` | Réponse attendue pour un code HTTP (`scenario="..."` pour la décrire) |
   | `@responseField` | Description d'un champ de la réponse |
   | `@hideFromAPIDocumentation` | Route exclue du contrat |

2. `php artisan scribe:generate` (Scribe 5) produit la page HTML, la spec OpenAPI et la collection
   Postman. La configuration est dans [`config/scribe.php`](../../config/scribe.php) ; sa graine Faker
   rend les exemples identiques d'une génération à l'autre. Scribe tire en revanche au hasard, sans
   graine possible, l'exemple des booléens déduits des règles de validation : un tel paramètre doit
   recevoir une annotation `@bodyParam … Example:` ou, à défaut, une valeur fixe dans
   `config/scribe.php` (stratégie `StaticData` des `bodyParameters`).
3. `php docs/api/build.php` corrige la spec et la copie ici. Scribe ne gère qu'un seul mécanisme
   d'authentification ; le script déclare la clé `X-API-KEY` comme schéma de sécurité `apiKey`
   et l'applique route par route. Il fixe aussi l'identifiant de la collection Postman et les noms
   de fichiers temporaires de la page HTML, pour une génération reproductible.

`config/scribe.php` ne renvoie aucune configuration quand Scribe n'est pas installé (image de
production, installée sans les dépendances de développement).

**Choix importants :**

- **Aucun appel réel à l'API** pendant la génération (`response_calls` désactivé) : les réponses
  documentées viennent des annotations et décrivent le comportement **attendu**. Pas besoin de base de données.
- Les écarts connus entre le contrat et le code (voir la section 10 des
  [spécifications fonctionnelles](../functionnal-spec/spec.md#10-écarts-et-anomalies-constatés))
  sont signalés dans la description des routes concernées (« Écart E-xx »).

## Mettre à jour le contrat

Après toute modification d'une route, d'une annotation ou des règles d'une Form Request, dans le conteneur `app` :

```bash
composer api-doc
```

Puis committer les fichiers régénérés (`docs/api/`, `.scribe/`, `resources/views/scribe/`,
`public/vendor/scribe/`) avec le changement de code, dans la même Pull Request.

Pour vérifier que la spec est valide :

```bash
docker run --rm -v "$PWD/docs/api":/spec redocly/cli:1.25.11 lint /spec/openapi.yaml
```

## Routes exclues du contrat

| Route | Raison |
| --- | --- |
| `GET /api/tags/{tag}` | Détail d'un tag par son libellé, sans usage par les clients |

Les routes non implémentées des catégories (création, modification, suppression) et des tags
(modification) ne sont plus déclarées (`->only([...])` dans `routes/api.php`).

## Points d'attention

- Les routes `PUT,PATCH` apparaissent en `PUT` dans la spec ; les deux verbes sont acceptés.
- Les points, les trophées (écart E-08) et les tags (écart E-10) n'ont pas de route d'écriture ou de
  suppression : ils sont calculés par le serveur ou partagés entre publications. Une telle requête
  répond **405** (méthode non autorisée).
- `GET /api/posts/comments/{id}` et `GET /api/posts/{id}` sont signalés comme chemins ambigus
  par le linter : `comments` peut être lu comme un `{id}`. Laravel les distingue grâce au verbe HTTP.
