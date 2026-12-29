# Conventions PHP et Laravel — EcoGest API

Règles de code applicables à **tout** code ajouté ou modifié dans ce dépôt, par un développeur
ou par un agent (Claude). Elles complètent l'[architecture](../technical-spec/architecture.md)
et sont vérifiées par la [quality gate](quality-gate.md).

Mots-clés : **DOIT** = obligatoire, **NE DOIT PAS** = interdit, **DEVRAIT** = recommandé sauf
raison argumentée dans la Pull Request.

---

## Sommaire

1. [Socle](#1-socle)
2. [Style et formatage](#2-style-et-formatage)
3. [Nommage](#3-nommage)
4. [Typage](#4-typage)
5. [Classes et objets](#5-classes-et-objets)
6. [Fonctions et méthodes](#6-fonctions-et-méthodes)
7. [Gestion des erreurs](#7-gestion-des-erreurs)
8. [Laravel par couche](#8-laravel-par-couche)
9. [Eloquent et base de données](#9-eloquent-et-base-de-données)
10. [Sécurité](#10-sécurité)
11. [Configuration et environnement](#11-configuration-et-environnement)
12. [Dates, argent, chaînes](#12-dates-argent-chaînes)
13. [Logs](#13-logs)
14. [Tests](#14-tests)
15. [Commentaires et documentation](#15-commentaires-et-documentation)
16. [Dépendances Composer](#16-dépendances-composer)
17. [Aide-mémoire : code smells interdits](#17-aide-mémoire--code-smells-interdits)

---

## 1. Socle

| Règle | |
| --- | --- |
| Version de PHP | **8.5** (images Docker `docker/app`, CI). `composer.json` : `"php": "^8.5"`. |
| Version de Laravel | 13.x. Suivre la documentation de la version installée. L'arborescence héritée de Laravel 10 (`Http/Kernel`, `Exceptions/Handler`, providers) est conservée : Laravel 13 la supporte. |
| Standard | [PER Coding Style 2.0](https://www.php-fig.org/per/coding-style/) (successeur de PSR-12), appliqué par **Laravel Pint**. |
| Autoload | PSR-4 : le namespace DOIT correspondre exactement au chemin, casse comprise (`App\Http\Controllers\Api` ↔ `app/Http/Controllers/Api`). |
| Typage strict | Chaque fichier PHP de `app/`, `database/`, `routes/`, `tests/` DOIT commencer par `declare(strict_types=1);`. |
| Langue | Code (classes, variables, méthodes) en **anglais**. Commentaires et documentation en **français**. Messages d'erreur de l'API en anglais (voir SFD ENF-08). |

---

## 2. Style et formatage

Le formatage n'est **pas** discuté en revue : Pint fait foi.

```bash
vendor/bin/pint            # corrige
vendor/bin/pint --test     # vérifie (utilisé par la quality gate)
```

Configuration `pint.json` :

```json
{
    "preset": "per",
    "rules": {
        "declare_strict_types": true,
        "final_class": true,
        "ordered_imports": { "sort_algorithm": "alpha" },
        "no_unused_imports": true,
        "strict_comparison": true,
        "void_return": true,
        "global_namespace_import": { "import_classes": true, "import_functions": false }
    }
}
```

Règles complémentaires :

- une classe par fichier ;
- pas de code mort, pas de code commenté (l'historique est dans Git) ;
- 120 caractères maximum par ligne (DEVRAIT) ;
- `use` importés, pas de nom de classe complet (`\App\Mail\ReportMail`) dans le code ;
- virgule finale dans les listes multilignes (tableaux, arguments, paramètres).

---

## 3. Nommage

### 3.1 Général

| Élément | Convention | Exemple |
| --- | --- | --- |
| Classe, interface, enum, trait | `PascalCase` | `PostService` |
| Méthode, variable, propriété | `camelCase` | `findById()`, `$authorId` |
| Constante, cas d'enum | `PascalCase` pour les cas d'enum, `UPPER_SNAKE_CASE` pour les constantes | `PostType::Challenge`, `MAX_IMAGE_SIZE_KB` |
| Booléen | Préfixe `is`, `has`, `can`, `should` | `$isCompleted`, `canView()` |
| Collection | Pluriel | `$posts`, `$tagLabels` |
| Méthode qui renvoie `null` si absent | `find…` | `findById(): ?Post` |
| Méthode qui lève une exception si absent | `get…` | `getById(): Post` |
| Méthode qui vérifie et lève une exception | `ensure…` | `ensureIsOwner()` |

Noms explicites : pas d'abréviation (`$usr`, `$cat`, `$upc`), pas de nom générique (`$data`,
`$tmp`, `$res`, `$arr`) sauf portée de quelques lignes.

### 3.2 Par type de classe

| Type | Suffixe / forme | Dossier | Exemple |
| --- | --- | --- | --- |
| Interface de service | `…Interface` | `app/Services/Contracts` | `PostServiceInterface` |
| Interface d'infrastructure | `…Interface` | `app/Services/Contracts/Gateways` | `NotifierInterface` |
| Interface de repository | `…RepositoryInterface` | `app/Repositories/Contracts` | `PostRepositoryInterface` |
| Service | `…Service` | `app/Services` | `PostService` |
| Repository Eloquent | `Eloquent…Repository` | `app/Repositories/Eloquent` | `EloquentPostRepository` |
| DTO d'entrée | `…Input` (verbe + nom) | `app/Services/DTO/Input` | `CreatePostInput` |
| DTO de sortie | `…Output` | `app/Services/DTO/Output` | `PostOutput` |
| Mapper | `…Mapper` | `app/Services/Mappers` | `PostMapper` |
| Exception métier | `…Exception` | `app/Services/Exceptions` | `NotFoundException` |
| Enum | Nom singulier | `app/Services/Enums` | `PostType`, `Level` |
| Modèle (DAO) | Nom singulier, sans suffixe | `app/Models` | `Post`, `UserPostParticipation` |
| Adaptateur d'infrastructure | Technologie + rôle | `app/Infrastructure/<Domaine>` | `LaravelNotifier`, `LocalImageStorage` |
| Contrôleur | `…Controller` (singulier) | `app/Http/Controllers/Api` | `PostController` |
| Form Request | Verbe + nom + `Request` | `app/Http/Requests/<Domaine>` | `StorePostRequest` |
| API Resource | `…Resource` | `app/Http/Resources` | `PostResource` |
| Middleware | Verbe à l'impératif | `app/Http/Middleware` | `EnsureApiKey` |
| Notification | Événement au passé | `app/Infrastructure/Notifications` | `PostLiked` |
| Test | `…Test` | `tests/Unit`, `tests/Feature` | `PostServiceTest` |

### 3.3 Base de données et routes

| Élément | Convention | Exemple |
| --- | --- | --- |
| Table | `snake_case`, pluriel | `posts`, `user_trophies` |
| Table pivot | Deux tables au singulier, ordre alphabétique | `post_tag` |
| Colonne | `snake_case` | `start_date` |
| Clé étrangère | `<singulier>_id` | `category_id` |
| Booléen | `is_…`, `has_…` | `is_private` |
| URL | `kebab-case`, ressources au pluriel | `/api/users/{userId}/categories-points` |
| Paramètre de route | `camelCase` | `{postId}` |
| Champ JSON | `snake_case` | `access_token`, `total_point` |

> Les tables existantes (`user_post_participation`, `tag_post`…) ne respectent pas toutes ces règles.
> Ne pas les renommer sans migration et Pull Request dédiées.

---

## 4. Typage

- Chaque paramètre, retour et propriété DOIT être typé. `mixed` est interdit sauf à la frontière
  d'une API tierce.
- Retour `void` explicite pour les méthodes qui ne renvoient rien.
- Nullabilité explicite (`?Post`). Préférer une exception ou un objet vide à `null` quand
  l'absence n'est pas un cas normal.
- Les tableaux DOIVENT être décrits en PHPDoc, car PHP ne type pas leur contenu :

  ```php
  /** @param list<string> $labels */
  /** @return array<int, PostOutput> */
  /** @param array{title: string, level: Level} $attributes */
  ```

- Les valeurs fermées DOIVENT être des **enums** adossées (`enum PostType: string`), jamais des
  chaînes libres ni des constantes de classe.
- Comparaisons strictes uniquement : `===`, `!==`, `in_array($x, $list, true)`.
  `==` et `!=` sont interdits.
- Pas de conversion implicite : `(int)`, `(string)` explicites aux frontières (requête, base).

---

## 5. Classes et objets

### 5.1 Règles

| Règle | Détail |
| --- | --- |
| `final` par défaut | Toute classe DOIT être `final`, sauf si elle est conçue pour l'héritage (classe abstraite, modèle de base). |
| Pas de `static` | Aucune méthode ou propriété `static` dans `app/Services`, `app/Repositories`, `app/Models`, `app/Http`, `app/Infrastructure`. Exceptions : constructeurs nommés de DTO (`::fromArray()`), méthodes d'enum, API imposée par Laravel. |
| Pas de façade ni helper global | `Auth::`, `DB::`, `Mail::`, `Storage::`, `Hash::`, `Log::`, `auth()`, `request()`, `app()`, `now()` sont interdits dans `app/Services`, `app/Repositories` et `app/Models` (contrôlé par PHPStan). Injecter le contrat Laravel correspondant (`Illuminate\Contracts\…`) ou une interface du projet. |
| Injection par constructeur | Promotion de propriétés `private readonly`. Pas d'injection par *setter*, pas de *service locator* (`app(Foo::class)`). |
| Dépendre d'interfaces | Un constructeur DOIT recevoir des interfaces, pas des implémentations (sauf DTO, mappers, enums). |
| Composition plutôt qu'héritage | Pas de classe de base « fourre-tout » (`BaseService`). Pas de *traits* métier. |
| Petite surface publique | Méthodes `private` par défaut. Seules les méthodes de l'interface sont publiques. |
| Immutabilité | DTO et objets valeur en `final readonly class`. |

### 5.2 Exemple

```php
<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\Contracts\CommentRepositoryInterface;
use App\Services\Contracts\AccessPolicyInterface;
use App\Services\Contracts\CommentServiceInterface;
use App\Services\DTO\Output\CommentOutput;
use App\Services\Exceptions\NotFoundException;
use App\Services\Mappers\PostMapper;

final class CommentService implements CommentServiceInterface
{
    public function __construct(
        private readonly CommentRepositoryInterface $comments,
        private readonly AccessPolicyInterface $access,
        private readonly PostMapper $mapper,
    ) {}

    #[Override]
    public function update(int $actorId, int $commentId, string $content): CommentOutput
    {
        $comment = $this->comments->findById($commentId) ?? throw new NotFoundException();
        $this->access->ensureIsOwner($actorId, $comment->author_id);

        return $this->mapper->toCommentOutput($this->comments->updateContent($comment, $content));
    }
}
```

---

## 6. Fonctions et méthodes

| Règle | Seuil |
| --- | --- |
| Longueur d'une méthode | ≤ 20 lignes (DEVRAIT), ≤ 40 (DOIT) |
| Complexité cyclomatique | ≤ 10 |
| Paramètres | ≤ 4 ; au-delà, passer un DTO |
| Imbrication | ≤ 2 niveaux ; utiliser des *early returns* |
| Longueur d'une classe | ≤ 300 lignes, ≤ 10 dépendances injectées |

- Une méthode fait **une** chose, à **un** niveau d'abstraction.
- *Early return* plutôt que `else` :

  ```php
  // ❌
  if ($post !== null) {
      if ($post->author_id === $actorId) {
          // ...
      } else {
          throw new ForbiddenException();
      }
  }

  // ✅
  if ($post === null) {
      throw new NotFoundException('Post not found.');
  }
  $this->access->ensureIsOwner($actorId, $post->author_id);
  ```

- Pas de paramètre booléen qui change le comportement (`save(bool $notify)`) : deux méthodes.
- Pas de valeur magique : constante nommée ou enum (`TROPHY_THRESHOLD = 250`).
- Pas d'effet de bord caché dans un *getter* ou une méthode `is…()`.
- Arguments nommés pour les appels peu lisibles : `paginate(perPage: 8, page: $page)`.

---

## 7. Gestion des erreurs

- Les erreurs métier sont des **exceptions typées** (`NotFoundException`, `ForbiddenException`,
  `ConflictException`, `BusinessRuleException`), converties en HTTP par `app/Exceptions/Handler.php`.
  Un service ne renvoie jamais `response()->json(...)`.
- Les contrôleurs n'ont pas de `try/catch` : le gestionnaire d'exceptions centralise.
- Interdit : `catch (\Exception $e)` qui avale l'erreur ou renvoie `$e->getMessage()` au client
  (fuite d'informations internes).
- Un `catch` DOIT soit traiter l'erreur, soit la relancer en l'enveloppant
  (`throw new XxxException('...', previous: $e)`).
- Pas de `@` (opérateur de suppression d'erreur), pas de `die()`, `exit()`, `dd()`, `dump()`,
  `var_dump()`, `print_r()` dans le code versionné.
- Les messages d'erreur destinés au client restent génériques ; le détail va dans les logs.

---

## 8. Laravel par couche

### 8.1 Routes

- Toutes les routes de l'API dans `routes/api.php`, groupées par middleware.
- `Route::apiResource(...)->only([...])` : ne déclarer que les actions implémentées.
- Pas de closure dans les routes (empêche `route:cache`).
- Contraintes sur les paramètres : `->whereNumber('postId')`.

### 8.2 Middlewares

- Un middleware = une préoccupation transverse (clé API, authentification, permission, débit).
- Pas de logique métier, pas d'accès direct à la base hors authentification.
- Les secrets sont comparés avec `hash_equals()`.

### 8.3 Contrôleurs

- Une méthode de contrôleur = valider (Form Request) → appeler **un** service → renvoyer une Resource.
- Aucun accès Eloquent, aucune règle métier, pas de `$request->validate()` inline.
- Méthodes REST standard (`index`, `show`, `store`, `update`, `destroy`) ; une action hors CRUD
  DEVRAIT être un contrôleur invocable (`__invoke`).
- Codes HTTP : `201` à la création, `204` pour une suppression sans corps, `200` sinon.

### 8.4 Form Requests

- Une par route qui reçoit des données. `authorize()` renvoie `true` (les permissions sont gérées
  par middleware et par le métier).
- Règles sous forme de tableaux (`['required', 'string', 'max:255']`), pas de chaînes `'required|string'`.
- `Rule::enum()` / `new Enum()` pour les enums, `exists:` pour les clés étrangères.
- Méthode `toDto()` qui construit le DTO d'entrée.

### 8.5 API Resources

- Une Resource par DTO de sortie. Le JSON DOIT correspondre au [contrat OpenAPI](../api/openapi.yaml).
- Ne jamais renvoyer un modèle Eloquent ou un tableau construit à la main.
- Toute modification de la forme d'une réponse DOIT mettre à jour les annotations Scribe et
  régénérer le contrat (`composer api-doc`) dans la même Pull Request.

### 8.6 Services, DTO, mappers

Voir [architecture §5](../technical-spec/architecture.md#5-couche-métier--services-et-dto).
En résumé : interface obligatoire, DTO `final readonly`, utilisateur courant passé en paramètre,
transactions via `TransactionManagerInterface`.

### 8.7 Notifications, mails, jobs

- Envoyés via les interfaces d'infrastructure (`NotifierInterface`, `MailerInterface`).
- Un service externe appelé par une notification passe par un **canal de notification** dédié, dont les
  dépendances sont injectées (ex. `app/Notifications/Channels/PusherBeamsChannel.php`) : jamais de `new`
  d'un client HTTP ni d'appel réseau dans `toBroadcast()` / `toArray()`.
- Les envois lents (mail, push) DEVRAIENT implémenter `ShouldQueue`.
- Un job reçoit des identifiants, pas des modèles complets, et DOIT être idempotent.

### 8.8 Annotations Scribe

Chaque méthode de contrôleur exposée DOIT porter les annotations décrites dans
[docs/api/README.md](../api/README.md) : `@group`, entrées (`@urlParam`, `@queryParam`,
`@bodyParam`), une réponse par code HTTP possible, `@unauthenticated` le cas échéant.

---

## 9. Eloquent et base de données

| Règle | Détail |
| --- | --- |
| Eloquent uniquement dans les repositories | Aucun `Model::query()`, `->where()`, `DB::` ailleurs. |
| Pas de N+1 | Charger les relations avec `with()`. `Model::preventLazyLoading(! app()->isProduction())` dans `AppServiceProvider`. |
| Pas de `SELECT *` inutile sur gros volumes | `select()` des colonnes utiles pour les listes. |
| Pagination obligatoire | Toute liste potentiellement longue est paginée. |
| Compter en base | `->count()`, `->exists()` sur la requête, jamais `->get()->count()`. |
| `$fillable` explicite | Liste blanche, sans `id`. `$guarded = []` est interdit. |
| Casts | Dates en `immutable_date` / `immutable_datetime`, enums castés, booléens castés. |
| Relations nommées | Singulier pour `belongsTo` (`author()`), pluriel pour `hasMany` (`comments()`). |
| Transactions | Toute opération qui écrit dans plusieurs tables est transactionnelle. |
| SQL brut | Interdit, sauf besoin justifié ; alors uniquement avec *bindings* (`whereRaw('x = ?', [$v])`). |
| Migrations | Une migration par changement, jamais modifier le schéma d'une migration déjà déployée (seul un reformatage par Pint est toléré). `down()` implémenté. Index sur toutes les clés étrangères et colonnes filtrées. Contraintes `UNIQUE` pour les règles d'unicité. |
| Seeders / factories | Une factory par modèle ; seeders réservés aux données de référence (catégories, récompenses) et au développement. |

---

## 10. Sécurité

Référence : [OWASP API Security Top 10](https://owasp.org/API-Security/).

| Risque | Règle |
| --- | --- |
| **Contrôle d'accès** (API1, API5) | Toute lecture ou écriture d'une ressource vérifie la propriété ou la visibilité (`AccessPolicyInterface`). Ne jamais faire confiance à un identifiant d'utilisateur reçu dans l'URL ou le corps pour décider des droits : utiliser l'utilisateur authentifié. |
| **Authentification** (API2) | Jetons Sanctum ; jetons de réinitialisation à usage unique, hachés en base, expirant (60 min). Limitation de débit sur `login`, `register`, `request-reset-password`. |
| **Exposition de données** (API3) | Pas de modèle sérialisé directement ; les Resources listent les champs. Ne jamais exposer `password`, jetons, e-mail des autres utilisateurs hors besoin. |
| **Mass assignment** (API3) | `$fillable` strict ; ne jamais passer `$request->all()` à `create()` / `update()`. Les champs calculés (`badge_id`, points) ne sont jamais modifiables par le client. |
| **Consommation de ressources** (API4) | Pagination, limites de taille (`max:`), `throttle`. |
| **Injection** | Requêtes paramétrées uniquement ; pas de concaténation dans `whereRaw`, `orderByRaw`. Valider les champs de tri. |
| **Fichiers** | Validation `image|mimes:jpg,jpeg,png|max:2048` ; SVG interdit (peut contenir du script) ; nom de fichier généré par le serveur ; lecture limitée au dossier des images (pas de `../`). |
| **Secrets** | Jamais dans le code ni dans Git ; uniquement dans `.env` / secrets GitHub. Comparaison à temps constant (`hash_equals`). |
| **Erreurs** | `APP_DEBUG=false` en production ; pas de message d'exception renvoyé au client. |
| **Dépendances** | `composer audit` sans vulnérabilité. |
| **Mots de passe** | `Hash::make` via `PasswordHasherInterface` ; règle `Password::min(8)->mixedCase()->numbers()->symbols()`. |

---

## 11. Configuration et environnement

- `env()` est **uniquement** appelé dans `config/*.php`. Le code lit `config('…')`, ou mieux reçoit
  la valeur injectée.
- Toute nouvelle variable DOIT être ajoutée à `.env.example` (sans valeur secrète) et, si elle est
  utilisée en production, à [docs/pipeline/pipeline.md](../pipeline/pipeline.md) et au workflow.
- Les valeurs métier paramétrables (taille de page, seuil de trophée) vivent dans un fichier
  `config/ecogest.php`.

---

## 12. Dates, argent, chaînes

- Dates : `CarbonImmutable`, jamais `DateTime` mutable ni `strtotime()`. La date courante vient
  de `ClockInterface` (testable), pas de `now()` ni `new DateTime()` dans le métier.
- Fuseau : stockage en UTC, conversion à l'affichage côté client.
- Format d'échange : `Y-m-d` pour une date, ISO 8601 pour un horodatage.
- Chaînes : fonctions multi-octets (`mb_strlen`, `Str::lower`) pour le texte saisi par l'utilisateur.
- Comparaison insensible à la casse côté base : `ILIKE` (PostgreSQL) dans les repositories.

---

## 13. Logs

- Via `Psr\Log\LoggerInterface` injecté.
- Niveaux : `error` (action impossible), `warning` (anomalie récupérée), `info` (événement métier
  notable), `debug` (développement uniquement).
- Contexte structuré : `$this->logger->warning('Push notification failed', ['user_id' => $id])`.
- Interdit dans les logs : mots de passe, jetons, clé API, contenu complet des requêtes.

---

## 14. Tests

| Type | Dossier | Portée | Base de données |
| --- | --- | --- | --- |
| **Unitaire** | `tests/Unit` | Un service, un mapper, un calcul. Dépendances remplacées par des doublures (Mockery) des interfaces. | Non |
| **Intégration** | `tests/Integration` | Un repository contre une vraie base PostgreSQL de test. | Oui (`RefreshDatabase`) |
| **Fonctionnel** | `tests/Feature` | Une route HTTP de bout en bout : middlewares, validation, codes HTTP, forme JSON. | Oui |

Règles :

- tout code ajouté ou modifié est couvert par des tests ; couverture minimale : voir
  [quality gate](quality-gate.md) ;
- nom de méthode qui décrit le comportement :
  `test_it_refuses_to_update_a_post_with_other_participants()` ;
- structure **Arrange / Act / Assert**, un comportement par test ;
- données construites avec les factories, pas de dépendance aux seeders ni à l'ordre des tests ;
- chaque règle de gestion (RG-xx) et chaque écart corrigé (E-xx) de la SFD a au moins un test ;
- les tests fonctionnels vérifient aussi les cas d'erreur : 401, 403, 404, 409, 422 ;
- pas d'appel réseau réel : `Notification::fake()`, `Mail::fake()`, `Storage::fake()` ou doublures
  des interfaces d'infrastructure.

---

## 15. Commentaires et documentation

- Le code se lit sans commentaire : un commentaire explique **pourquoi**, jamais **quoi**.
- PHPDoc uniquement quand il apporte une information que la signature ne donne pas
  (contenu des tableaux, exceptions levées `@throws`, génériques).
- Pas de PHPDoc qui répète la signature (`@param int $id L'id`).
- Les `TODO` DOIVENT référencer un ticket : `// TODO(#42): ...`.
- Toute évolution fonctionnelle met à jour la [SFD](../functionnal-spec/spec.md) ; toute évolution
  d'API met à jour le contrat ([docs/api](../api/README.md)) dans la même Pull Request.

---

## 16. Dépendances Composer

- Ajouter une dépendance seulement si elle est maintenue, populaire et sans alternative native.
- Outils de développement en `require-dev`.
- `composer.lock` versionné ; `composer validate --strict` sans erreur.
- Pas de version `*` ou `dev-master` ; contraintes `^x.y`.

---

## 17. Aide-mémoire : code smells interdits

| Smell | Exemple | Correction |
| --- | --- | --- |
| Contrôleur obèse | Requêtes et calculs dans le contrôleur | Service + repository |
| Classe dieu | Service de 600 lignes, 15 dépendances | Découper par cas d'usage |
| Méthode longue | > 40 lignes | Extraire des méthodes privées |
| Duplication | Même contrôle « compte privé » copié dans 5 contrôleurs | `AccessPolicyInterface` |
| Obsession des primitifs | `string $type = 'challenge'` | Enum `PostType` |
| Tableaux associatifs entre couches | `return ['user' => ..., 'post' => ...]` | DTO |
| Code mort | Variable, méthode, `use` inutilisés | Supprimer |
| Code commenté | `// $post->save();` | Supprimer |
| Nombre magique | `if ($points >= 250)` | `TROPHY_THRESHOLD` / config |
| Statique / façade dans le métier | `Mail::to()`, `UserPointService::getLevelInPoints()` | Interface injectée |
| Comparaison lâche | `if ($a == $b)` | `===` |
| Chargement N+1 | `foreach ($posts as $post) { $post->user; }` | `with('user')` |
| Exception avalée | `catch (Exception $e) {}` | Traiter ou relancer |
| Vérification après usage | `firstOrFail()` puis `if (!$x)` | Une seule vérification |
| Effet de bord dans une boucle d'affichage | Accès à `$post->comment` pour « charger » | `with()` explicite |
