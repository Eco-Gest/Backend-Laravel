# Architecture technique — EcoGest API

| | |
| --- | --- |
| **Statut** | Architecture **en place** depuis la refonte n-tiers (branche `refacto/n-tier-architecture`). Écarts restants : [§10](#10-migration-depuis-le-code-actuel). |
| **Stack** | PHP 8.5, Laravel 13, PostgreSQL, Eloquent (ORM), Laravel Sanctum 4, Pusher Channels et Beams |
| **Documents liés** | [SFD](../functionnal-spec/spec.md) · [Contrat d'API](../api/README.md) · [Conventions PHP / Laravel](../claude-tasks/conventions-php.md) · [Quality gate](../claude-tasks/quality-gate.md) |

---

## Sommaire

1. [Principes](#1-principes)
2. [Vue d'ensemble n-tiers](#2-vue-densemble-n-tiers)
3. [Arborescence](#3-arborescence)
4. [Couche présentation : routes, middlewares, contrôleurs](#4-couche-présentation--routes-middlewares-contrôleurs)
5. [Couche métier : services et DTO](#5-couche-métier--services-et-dto)
6. [Couche d'accès aux données : repositories et DAO](#6-couche-daccès-aux-données--repositories-et-dao)
7. [Infrastructure : services externes](#7-infrastructure--services-externes)
8. [Injection de dépendances](#8-injection-de-dépendances)
9. [Base de données](#9-base-de-données)
10. [Migration depuis le code actuel](#10-migration-depuis-le-code-actuel)

---

## 1. Principes

| Principe | Application |
| --- | --- |
| **Architecture n-tiers** | Trois couches : présentation (HTTP), métier (business), accès aux données (DAL). Chacune a une responsabilité unique. |
| **Dépendances vers le bas uniquement** | Présentation → Métier → Accès aux données. Une couche ne connaît jamais celle du dessus. |
| **Interface / implémentation** | Chaque service et chaque repository est exposé par une **interface**. Les classes dépendent des interfaces, jamais des implémentations. |
| **Injection de dépendances** | Toutes les dépendances arrivent par le constructeur, résolues par le conteneur de services de Laravel. |
| **Pas de statique** | Aucune méthode `static` métier, aucune façade (`Auth::`, `DB::`, `Mail::`…) ni helper global (`auth()`, `request()`…) dans les couches métier et données. |
| **Objets typés entre les couches** | Les données circulent sous forme de **DTO** immuables, pas de tableaux associatifs ni de modèles Eloquent exposés au client. |
| **Testabilité** | Chaque service se teste unitairement en remplaçant ses dépendances (interfaces) par des doublures. |

---

## 2. Vue d'ensemble n-tiers

```mermaid
flowchart TB
    Client["Clients<br/>App mobile Flutter · Front Vue.js"]

    subgraph P["① Couche présentation — app/Http"]
        direction TB
        R["Routes<br/>routes/api.php"]
        MW["Middlewares<br/>clé API · jeton Sanctum · permissions · throttle"]
        FR["Form Requests<br/>validation → DTO d'entrée"]
        C["Contrôleurs<br/>(fins : orchestration HTTP)"]
        RS["API Resources<br/>DTO de sortie → JSON"]
        R --> MW --> FR --> C --> RS
    end

    subgraph B["② Couche métier — app/Services"]
        direction TB
        SI["Interfaces de services<br/>PostServiceInterface…"]
        S["Services<br/>règles de gestion"]
        DTO["DTO<br/>Input / Output"]
        EX["Exceptions métier"]
        SI -.implémentée par.-> S
    end

    subgraph D["③ Couche accès aux données — app/Repositories, app/Models"]
        direction TB
        RI["Interfaces de repositories<br/>PostRepositoryInterface…"]
        RE["Repositories Eloquent<br/>CRUD + requêtes"]
        M["Modèles Eloquent = DAO"]
        RI -.implémentée par.-> RE
        RE --> M
    end

    subgraph I["Infrastructure — app/Infrastructure"]
        N["Notifications<br/>Pusher Channels / Beams"]
        ML["Mails SMTP"]
        ST["Stockage d'images"]
    end

    DB[("PostgreSQL")]

    Client -- "HTTPS + X-API-KEY + Bearer" --> R
    C -- "DTO d'entrée" --> SI
    S -- "DTO de sortie" --> C
    S --> RI
    S -. "interfaces définies<br/>par le métier" .-> I
    M --> DB
```

### Responsabilités et interdits

| Couche | Fait | Ne fait jamais |
| --- | --- | --- |
| **Présentation** | Routage, authentification, permissions de route, validation des entrées, conversion Request → DTO, appel d'**un** service, conversion DTO → JSON, codes HTTP | Règle métier, requête en base, appel à un repository ou à un modèle |
| **Métier** | Règles de gestion (SFD), contrôle d'accès aux ressources, orchestration des repositories, transactions, conversion DAO → DTO, déclenchement des notifications | Lire la requête HTTP, renvoyer une réponse HTTP, écrire du SQL ou du query builder, utiliser une façade |
| **Accès aux données** | CRUD, requêtes (filtres, tri, pagination, chargement des relations), mapping objet-relationnel | Règle métier, validation, connaissance des DTO ou du HTTP |

### Cycle d'une requête : `POST /api/posts`

```mermaid
sequenceDiagram
    autonumber
    actor U as Client
    participant MW as Middlewares
    participant FR as StorePostRequest
    participant C as PostController
    participant S as PostService
    participant G as PointService
    participant R as PostRepository
    participant DB as PostgreSQL

    U->>MW: POST /api/posts (X-API-KEY, Bearer, JSON)
    MW->>MW: EnsureApiKey ✓ · auth:sanctum ✓
    MW->>FR: requête authentifiée
    FR->>FR: règles de validation (sinon 422)
    FR->>C: CreatePostInput (DTO)
    C->>S: create(CreatePostInput)
    activate S
    S->>S: règles métier (dates d'un défi…)
    S->>R: create([...])
    R->>DB: INSERT posts
    DB-->>R: ligne créée
    R-->>S: Post (DAO)
    S->>R: addParticipant(...)
    S->>G: awardForAction(Post) si action
    S-->>C: PostOutput (DTO)
    deactivate S
    C-->>U: 201 + PostResource (JSON)
```

En cas d'erreur métier, le service lève une exception (`NotFoundException`, `ForbiddenException`…)
que le gestionnaire d'exceptions convertit en réponse HTTP (§5.4).

---

## 3. Arborescence

Les noms de dossiers historiques de Laravel sont conservés pour la couche métier (`App\Services`) et les
DAO (`App\Models`) : les tests unitaires, qui ne doivent pas changer, référencent ces classes, et la table
`notifications` stocke le nom de classe `App\Models\User`.

```
app/
├── Http/                                  ① PRÉSENTATION
│   ├── Controllers/Api/                   contrôleurs fins : Form Request → un service → Resource
│   │   └── PostController.php
│   ├── Middleware/
│   │   └── EnsureApiKey.php               clé X-API-KEY (hash_equals)
│   ├── Requests/<Domaine>/                validation + toDto()
│   │   └── Post/StorePostRequest.php
│   └── Resources/                         DTO de sortie → JSON du contrat
│       └── PostResource.php
├── Exceptions/Handler.php                 exceptions métier → réponses HTTP (§5.4)
├── Policies/                              adaptateurs Gate, délèguent à AccessPolicyInterface
│
├── Services/                              ② MÉTIER
│   ├── Contracts/                         interfaces des services
│   │   ├── PostServiceInterface.php
│   │   └── Gateways/                      interfaces des services externes
│   │       └── NotifierInterface.php
│   ├── PostService.php                    implements PostServiceInterface
│   ├── AccessPolicy.php                   visibilité et propriété (§5.3)
│   ├── DTO/
│   │   ├── Input/CreatePostInput.php
│   │   └── Output/PostOutput.php
│   ├── Mappers/PostMapper.php             DAO → DTO de sortie
│   ├── Enums/PostType.php, Level.php…
│   └── Exceptions/NotFoundException.php…
│
├── Repositories/                          ③ ACCÈS AUX DONNÉES
│   ├── Contracts/PostRepositoryInterface.php
│   └── Eloquent/EloquentPostRepository.php
├── Models/                                DAO Eloquent
│   └── Post.php
│
├── Infrastructure/                        ADAPTATEURS EXTERNES
│   ├── Notifications/LaravelNotifier.php  implements NotifierInterface
│   ├── Mail/LaravelMailer.php
│   ├── Storage/LocalImageStorage.php
│   ├── Database/DatabaseTransactionManager.php
│   ├── Security/LaravelPasswordHasher.php
│   └── Clock/SystemClock.php
├── Notifications/, Mail/                  contenu des notifications et e-mails (utilisés par l'infrastructure)
│
└── Providers/
    ├── RepositoryServiceProvider.php      interface → implémentation (données)
    └── BusinessServiceProvider.php        interface → implémentation (métier, infra)
```

---

## 4. Couche présentation : routes, middlewares, contrôleurs

### 4.1 Middlewares

Ordre d'exécution sur une route protégée :

```mermaid
flowchart LR
    A[Requête] --> B["throttle:api<br/>limitation de débit"]
    B --> C["EnsureApiKey<br/>header X-API-KEY"]
    C --> D["auth:sanctum<br/>jeton Bearer"]
    D --> E["EnsureAbility<br/>permission de route"]
    E --> F[Contrôleur]
    C -- invalide --> X1[403]
    D -- invalide --> X2[401]
    E -- refusé --> X3[403]
    B -- dépassé --> X4[429]
```

| Middleware | Rôle | Échec |
| --- | --- | --- |
| `throttle:api` | Limite le nombre de requêtes par client | 429 |
| `EnsureApiKey` | Vérifie `X-API-KEY` avec une comparaison à temps constant (`hash_equals`) | 403 |
| `auth:sanctum` | Authentifie l'utilisateur à partir du jeton Bearer | 401 |
| `EnsureAbility` | Vérifie une **permission de route** (capacité du jeton Sanctum, rôle) | 403 |

**Deux niveaux de permissions :**

| Niveau | Exemple | Où |
| --- | --- | --- |
| **Permission de route** : l'utilisateur a-t-il le droit d'appeler cette route ? | Jeton avec la capacité `posts:write`, rôle modérateur | Middleware `EnsureAbility` |
| **Accès à une ressource** : a-t-il le droit sur *cet* objet ? | Seul l'auteur modifie sa publication ; compte privé ; blocage | Couche métier (§5.3) |

L'accès à une ressource dépend des données. Il est donc vérifié dans le service, qui le garantit
quel que soit le point d'entrée (HTTP, commande artisan, job).

### 4.2 Form Requests

Une classe `FormRequest` par route qui reçoit des données. Elle :

- déclare les règles de validation (`rules()`) ; en cas d'échec, Laravel renvoie **422** ;
- expose `toDto(): XxxInput` qui construit le DTO d'entrée, avec l'identifiant de l'utilisateur
  connecté.

```php
final class StorePostRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'type'        => ['required', new Enum(PostType::class)],
            'level'       => ['required', new Enum(Level::class)],
            'title'       => ['nullable', 'string', 'max:255'],
            'start_date'  => ['required_if:type,challenge', 'nullable', 'date'],
            'end_date'    => ['required_if:type,challenge', 'nullable', 'date', 'after_or_equal:start_date'],
            'tags'        => ['array'],
            'tags.*.label'=> ['required', 'string', 'max:50'],
        ];
    }

    public function toDto(): CreatePostInput
    {
        return new CreatePostInput(
            authorId: (int) $this->user()->id,
            categoryId: $this->integer('category_id'),
            type: PostType::from($this->string('type')->value()),
            level: Level::from($this->string('level')->value()),
            title: $this->input('title'),
            startDate: $this->date('start_date')?->toImmutable(),
            endDate: $this->date('end_date')?->toImmutable(),
            tags: array_column($this->input('tags', []), 'label'),
        );
    }
}
```

### 4.3 Contrôleurs

Les contrôleurs sont **fins** : une méthode = un appel de service.

```php
final class PostController extends Controller
{
    public function __construct(
        private readonly PostServiceInterface $postService,
    ) {}

    public function store(StorePostRequest $request): JsonResponse
    {
        $post = $this->postService->create($request->toDto());

        return PostResource::make($post)->response()->setStatusCode(201);
    }

    public function update(UpdatePostRequest $request, int $id): PostResource
    {
        return PostResource::make($this->postService->update($id, $request->toDto()));
    }
}
```

### 4.4 API Resources

Une `JsonResource` par DTO de sortie. Elle fixe la forme exacte du JSON, qui doit correspondre
au [contrat OpenAPI](../api/openapi.yaml). Aucun modèle Eloquent n'est sérialisé directement.

---

## 5. Couche métier : services et DTO

### 5.1 DTO

Les DTO sont des classes `final readonly`, sans logique, typées strictement.

| Type | Rôle | Exemple |
| --- | --- | --- |
| **Input** | Données d'entrée d'un cas d'usage, construites par la Form Request | `CreatePostInput`, `UpdateProfileInput` |
| **Output** | Données renvoyées par un service, mises en forme par une API Resource | `PostOutput`, `UserProfileOutput` |
| **Pagination** | Liste paginée générique | `PaginatedOutput<T>` |

```php
final readonly class CreatePostInput
{
    /** @param list<string> $tags */
    public function __construct(
        public int $authorId,
        public int $categoryId,
        public PostType $type,
        public Level $level,
        public ?string $title,
        public ?CarbonImmutable $startDate,
        public ?CarbonImmutable $endDate,
        public array $tags = [],
    ) {}
}
```

Les valeurs fermées sont des **enums PHP** (`PostType`, `Level`, `RelationStatus`, `RewardType`).

### 5.2 Services

Un service par domaine, chacun exposé par une interface :

| Interface | Domaine (voir SFD) |
| --- | --- |
| `AuthServiceInterface` | Inscription, connexion, mot de passe |
| `UserServiceInterface` | Profil, suppression de compte |
| `PostServiceInterface` | Publications, fil, publications d'un tag |
| `ParticipationServiceInterface` | Rejoindre, terminer, quitter un défi |
| `UserActivityServiceInterface` | Historique d'un utilisateur : participations, actions, défis |
| `LikeServiceInterface`, `CommentServiceInterface` | Likes, commentaires |
| `RelationServiceInterface` | Abonnements, blocage |
| `SearchServiceInterface` | Recherche |
| `UserPointServiceInterface` | Calcul des points, trophées, badges |
| `CategoryPointsServiceInterface`, `TrophyServiceInterface` | Lecture des points et des trophées |
| `CategoryServiceInterface`, `TagServiceInterface` | Référentiels |
| `NotificationServiceInterface` | Liste des notifications |
| `ReportServiceInterface` | Signalement |
| `ImageServiceInterface` | Envoi et lecture des images |
| `AccessPolicyInterface` | Visibilité : comptes privés, blocage, propriété |

```php
interface PostServiceInterface
{
    /** @return PaginatedOutput<PostOutput> */
    public function feed(int $viewerId, int $page): PaginatedOutput;

    public function create(CreatePostInput $input): PostOutput;

    /** @throws NotFoundException|ForbiddenException|ConflictException */
    public function update(int $postId, UpdatePostInput $input): PostOutput;

    /** @throws NotFoundException|ForbiddenException */
    public function delete(int $postId, int $actorId): void;
}
```

```php
final class PostService implements PostServiceInterface
{
    public function __construct(
        private readonly PostRepositoryInterface $posts,
        private readonly ParticipationRepositoryInterface $participations,
        private readonly TagRepositoryInterface $tags,
        private readonly PointServiceInterface $points,
        private readonly AccessPolicyInterface $access,
        private readonly TransactionManagerInterface $transaction,
        private readonly PostMapper $mapper,
    ) {}

    public function create(CreatePostInput $input): PostOutput
    {
        if ($input->type === PostType::Challenge && ($input->startDate === null || $input->endDate === null)) {
            throw new BusinessRuleException('Un défi doit avoir une date de début et de fin.');
        }

        $post = $this->transaction->run(function () use ($input) {
            $post = $this->posts->create([
                'author_id'   => $input->authorId,
                'category_id' => $input->categoryId,
                'type'        => $input->type,
                'level'       => $input->level,
                'title'       => $input->title,
                'start_date'  => $input->startDate,
                'end_date'    => $input->endDate,
            ]);
            $this->tags->syncForPost($post, $input->tags);
            $this->participations->create($post->id, $input->authorId, completed: $input->type === PostType::Action);

            if ($input->type === PostType::Action) {
                $this->points->awardForPost($post, $input->authorId);
            }

            return $post;
        });

        return $this->mapper->toOutput($post);
    }
}
```

**Règles :**

- un service n'appelle **que des interfaces** : repositories, autres services, passerelles d'infrastructure ;
- l'utilisateur courant est passé en paramètre (`$actorId`, `$viewerId`), jamais lu via `auth()` ;
- les écritures multiples passent par `TransactionManagerInterface::run()` ;
- les calculs purs (points d'une publication, seuil de badge) sont isolés dans des méthodes sans
  effet de bord, faciles à tester.

### 5.3 Contrôle d'accès aux ressources

`AccessPolicyInterface` regroupe les règles transverses de la SFD (RG-T-03, RG-T-04) et la propriété :

```php
interface AccessPolicyInterface
{
    public function canView(int $viewerId, int $ownerId): bool;         // compte privé + blocage

    /** @throws ForbiddenException */
    public function ensureCanView(int $viewerId, int $ownerId): void;

    /** @throws ForbiddenException */
    public function ensureIsOwner(int $actorId, ?int $ownerId): void;   // auteur d'un post, d'un commentaire…
}
```

### 5.4 Exceptions métier

| Exception | Code HTTP | Usage |
| --- | --- | --- |
| `NotFoundException` | 404 | Ressource inexistante |
| `ForbiddenException` | 403 | Accès refusé à la ressource |
| `ConflictException` | 409 | État incompatible (déjà existant, post avec participants) |
| `BusinessRuleException` | 400 | Règle de gestion non respectée |

Toutes héritent de `App\Services\Exceptions\BusinessException`. Le gestionnaire d'exceptions
(`app/Exceptions/Handler.php`) les convertit en `{"error": "<message>"}` avec le code associé. Sans
message, la réponse est générique, comme le documente le contrat : `{"message": "Not Found"}` (404),
`{"message": "This action is unauthorized."}` (403). Deux exceptions gardent le format historique du
contrat : `InvalidCredentialsException` (400, `{"message": …}`) et `PasswordChangeException` (code 200,
statut dans le corps, écart E-12).
La couche métier ne connaît pas les codes HTTP : la correspondance est faite dans la présentation.

---

## 6. Couche d'accès aux données : repositories et DAO

### 6.1 Modèles Eloquent = DAO

Les modèles Eloquent sont les objets d'accès aux données (DAO) : une classe par table.
Ils contiennent **uniquement** :

- `$table`, `$fillable`, `$hidden` ;
- les `$casts` (dates, enums, booléens) ;
- les relations (`belongsTo`, `hasMany`…) ;
- éventuellement des *scopes* de requête simples.

Ils ne contiennent **aucune** règle métier (pas de calcul de points, pas de suppression en cascade
applicative).

```php
final class Post extends Model
{
    protected $fillable = ['category_id', 'author_id', 'title', 'description', 'image',
        'position', 'type', 'level', 'start_date', 'end_date'];

    protected $casts = [
        'type'       => PostType::class,
        'level'      => Level::class,
        'start_date' => 'immutable_date',
        'end_date'   => 'immutable_date',
    ];

    public function author(): BelongsTo { return $this->belongsTo(User::class, 'author_id'); }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function participations(): HasMany { return $this->hasMany(Participation::class); }
}
```

> Les enums sont définis dans la couche métier et utilisés par les *casts*. C'est la seule
> dépendance tolérée de la couche données vers la couche métier : des types valeurs sans logique.

### 6.2 Repositories

Un repository par agrégat. L'interface expose un **CRUD simple** et les requêtes dont les services
ont besoin. Elle ne connaît ni les DTO ni le HTTP : elle reçoit des scalaires ou des tableaux et
renvoie des DAO.

```php
interface PostRepositoryInterface
{
    public function findById(int $id): ?Post;

    /** @param array<string, mixed> $attributes */
    public function create(array $attributes): Post;

    /** @param array<string, mixed> $attributes */
    public function update(Post $post, array $attributes): Post;

    public function delete(Post $post): void;

    /** Fil d'actualité, relations chargées (pas de N+1). */
    public function paginateFeed(int $page, int $perPage): LengthAwarePaginator;

    public function countParticipants(int $postId): int;
}
```

```php
final class EloquentPostRepository implements PostRepositoryInterface
{
    private const FEED_RELATIONS = ['category', 'tags', 'likes', 'comments.author', 'participations.user', 'author.badge'];

    public function findById(int $id): ?Post
    {
        return Post::query()->find($id);
    }

    public function create(array $attributes): Post
    {
        return Post::query()->create($attributes);
    }

    public function paginateFeed(int $page, int $perPage): LengthAwarePaginator
    {
        return Post::query()
            ->with(self::FEED_RELATIONS)
            ->latest()
            ->paginate(perPage: $perPage, page: $page);
    }

    // ...
}
```

**Règles :**

- seuls les repositories utilisent Eloquent et le query builder ;
- les relations nécessaires sont chargées en une fois (`with()`), le chargement paresseux est
  interdit (`Model::preventLazyLoading()` hors production) ;
- un repository ne lève pas d'exception métier : il renvoie `null`, et le service décide.

### 6.3 Modèle de classes : exemple du module Publications

```mermaid
classDiagram
    direction LR

    class PostController {
        -PostServiceInterface postService
        +index(Request) PostResource[]
        +store(StorePostRequest) JsonResponse
        +update(UpdatePostRequest, int) PostResource
    }
    class PostServiceInterface {
        <<interface>>
        +feed(int viewerId, int page) PaginatedOutput
        +create(CreatePostInput) PostOutput
        +update(int, UpdatePostInput) PostOutput
        +delete(int, int) void
    }
    class PostService
    class PointServiceInterface {
        <<interface>>
        +awardForPost(Post, int userId) void
    }
    class AccessPolicyInterface {
        <<interface>>
        +ensureIsOwner(int, int) void
    }
    class PostRepositoryInterface {
        <<interface>>
        +findById(int) Post
        +create(array) Post
        +update(Post, array) Post
        +delete(Post) void
        +paginateFeed(int, int) LengthAwarePaginator
    }
    class EloquentPostRepository
    class Post {
        <<DAO Eloquent>>
    }
    class CreatePostInput {
        <<DTO>>
    }
    class PostOutput {
        <<DTO>>
    }

    PostController --> PostServiceInterface
    PostController ..> CreatePostInput
    PostServiceInterface <|.. PostService
    PostService --> PostRepositoryInterface
    PostService --> PointServiceInterface
    PostService --> AccessPolicyInterface
    PostService ..> PostOutput
    PostRepositoryInterface <|.. EloquentPostRepository
    EloquentPostRepository ..> Post
```

---

## 7. Infrastructure : services externes

Les services externes (Pusher, SMTP, stockage disque) sont cachés derrière des **interfaces
définies par la couche métier** (`app/Services/Contracts/Gateways`) et implémentées dans
`app/Infrastructure`. Le métier ne dépend d'aucun SDK.

| Interface (métier) | Implémentation (infrastructure) | Rôle |
| --- | --- | --- |
| `NotifierInterface` | `LaravelNotifier` (notifications base + Pusher Channels + Beams) | Like, commentaire, abonnement |
| `MailerInterface` | `LaravelMailer` | Mot de passe oublié, signalement |
| `ImageStorageInterface` | `LocalImageStorage` | Envoi, remplacement, lecture des images |
| `TransactionManagerInterface` | `DatabaseTransactionManager` | Transactions |
| `PasswordHasherInterface` | `LaravelPasswordHasher` (`Hasher` de Laravel) | Hachage des mots de passe |
| `ClockInterface` | `SystemClock` | Date courante (testable) |

`LaravelNotifier` envoie les notifications Laravel (`PostLiked`, `PostCommented`, `UserSubscribed`), qui ne
font que décrire leur contenu. La notification push passe par le canal
`App\Notifications\Channels\PusherBeamsChannel`, qui reçoit sa configuration et son client HTTP par injection.

---

## 8. Injection de dépendances

Les liaisons interface → implémentation sont déclarées dans deux *service providers*, enregistrés
dans `config/app.php`.

```php
final class RepositoryServiceProvider extends ServiceProvider
{
    /** @var array<class-string, class-string> */
    public array $bindings = [
        PostRepositoryInterface::class          => EloquentPostRepository::class,
        UserRepositoryInterface::class          => EloquentUserRepository::class,
        ParticipationRepositoryInterface::class => EloquentParticipationRepository::class,
        // ...
    ];
}

final class BusinessServiceProvider extends ServiceProvider
{
    /** @var array<class-string, class-string> */
    public array $singletons = [
        PostServiceInterface::class        => PostService::class,
        PointServiceInterface::class       => PointService::class,
        AccessPolicyInterface::class       => AccessPolicy::class,
        NotifierInterface::class           => LaravelNotifier::class,
        TransactionManagerInterface::class => DatabaseTransactionManager::class,
        // ...
    ];
}
```

```mermaid
flowchart LR
    C[PostController] -- "dépend de" --> SI[[PostServiceInterface]]
    SI -- "lié par BusinessServiceProvider" --> S[PostService]
    S -- "dépend de" --> RI[[PostRepositoryInterface]]
    RI -- "lié par RepositoryServiceProvider" --> R[EloquentPostRepository]
    T["Tests unitaires"] -. "doublure (mock)" .-> RI
```

**Conséquences :**

- remplacer une implémentation (autre ORM, autre fournisseur de notifications) ne touche qu'une ligne de provider ;
- dans les tests unitaires, les interfaces sont remplacées par des doublures (Mockery) ;
- aucune classe ne fait `new` sur un service ou un repository, et aucune n'utilise `app()` / `resolve()`
  pour aller chercher une dépendance (pas de *service locator*).

---

## 9. Base de données

### 9.1 Technologies

| Élément | Choix |
| --- | --- |
| SGBD | PostgreSQL 15 |
| ORM | Eloquent (Laravel 13) |
| Schéma | Migrations Laravel (`database/migrations`), jamais de modification manuelle |
| Données de test | Factories + seeders |
| Recherche texte | `ILIKE` (spécifique PostgreSQL) — à indexer avec `pg_trgm` si le volume augmente |

### 9.2 Modèle physique

```mermaid
erDiagram
    rewards ||--o{ users : "badge"
    users ||--o{ posts : "auteur"
    categories ||--o{ posts : "classe"
    users ||--o{ user_post_participation : "participe"
    posts ||--o{ user_post_participation : "a pour participants"
    users ||--o{ likes : "like"
    posts ||--o{ likes : "reçoit"
    users ||--o{ comments : "écrit"
    posts ||--o{ comments : "reçoit"
    posts ||--o{ tag_post : ""
    tags ||--o{ tag_post : ""
    users ||--o{ user_point_category : "cumule"
    categories ||--o{ user_point_category : ""
    users ||--o{ user_trophy : "gagne"
    categories ||--o{ user_trophy : ""
    users ||--o{ users_relation : "follower"
    users ||--o{ users_relation : "following"

    users {
        bigint id PK
        string username UK
        string email UK
        string password
        string image
        date birthdate
        text biography
        string position
        boolean is_private
        bigint badge_id FK
    }
    rewards {
        bigint id PK
        string title
        enum type "badge | trophy"
        int point "seuil"
    }
    categories {
        bigint id PK
        string title
        string image
    }
    posts {
        bigint id PK
        bigint category_id FK
        bigint author_id FK "nullable"
        string title
        text description
        string image
        enum type "action | challenge"
        enum level "easy | medium | hard"
        date start_date
        date end_date
    }
    user_post_participation {
        bigint id PK
        bigint post_id FK
        bigint participant_id FK
        boolean is_completed
    }
    likes {
        bigint id PK
        bigint post_id FK
        bigint user_id FK
    }
    comments {
        bigint id PK
        bigint post_id FK
        bigint author_id FK "nullable"
        text content
    }
    tags {
        bigint id PK
        string label
    }
    tag_post {
        bigint id PK
        bigint tag_id FK
        bigint post_id FK
    }
    user_point_category {
        bigint id PK
        bigint user_id FK
        bigint category_id FK
        int current_point
        int total_point
    }
    user_trophy {
        bigint id PK
        bigint user_id FK
        bigint category_id FK
    }
    users_relation {
        bigint id PK
        bigint follower_id FK
        bigint following_id FK
        enum status "pending | approved | blocked"
    }
```

Tables techniques non représentées : `personal_access_tokens` (Sanctum), `notifications`,
`password_reset_tokens`.

### 9.3 Contraintes d'unicité

Les doublons sont empêchés par la base, pas seulement par le code (migration
`2026_11_15_000000_add_unique_constraints`, qui a d'abord fusionné les doublons existants) :

| Table | Contrainte |
| --- | --- |
| `likes` | `UNIQUE (post_id, user_id)` |
| `user_post_participation` | `UNIQUE (post_id, participant_id)` |
| `user_point_category` | `UNIQUE (user_id, category_id)` |
| `users_relation` | `UNIQUE (follower_id, following_id)` |
| `tag_post` | `UNIQUE (tag_id, post_id)` |
| `tags` | `UNIQUE (label)` |
| `password_reset_tokens` | `PRIMARY KEY (email)` ; expiration de 60 minutes vérifiée par `AuthService` |

---

## 10. Migration depuis le code actuel

### 10.1 Fait (refonte n-tiers)

| Constat initial | Aujourd'hui |
| --- | --- |
| Contrôleurs avec requêtes Eloquent et règles métier | Contrôleurs fins : Form Request → un service → API Resource |
| Services concrets, sans interface, qui utilisent Eloquent | Interfaces de services, repositories Eloquent derrière leurs interfaces |
| `auth()->user()` dans les services | Utilisateur passé en paramètre (`$actorId`, `$viewerId`) |
| Façades `Mail::`, `DB::`, `Storage::`, `Hash::` | Interfaces d'infrastructure injectées (§7) ; interdit par PHPStan dans `app/Services`, `app/Repositories`, `app/Models` |
| Méthodes `static` | Méthodes d'instance ; seules restent des méthodes d'enum |
| Validation inline | Form Requests (`app/Http/Requests`) |
| Modèles Eloquent renvoyés en JSON | DTO de sortie + API Resources, même forme JSON que le contrat |
| Chaînes libres pour `type`, `level`, `status` | Enums PHP dans le métier (`PostType`, `Level`, `RelationStatus`, `RewardType`) |
| Chargement paresseux des relations dans des boucles (N+1) | `with()` dans les repositories (`PostRelations`) |
| Clé API comparée avec `==` | `EnsureApiKey` avec `hash_equals` |
| Écarts de sécurité E-01 à E-04, E-08 à E-10 | Corrigés (voir la SFD §10) |

Le comportement fonctionnel est inchangé, y compris les écarts fonctionnels documentés (E-05,
E-07, E-11, E-12, E-13, E-17, E-19). Les routes qui répondaient 500 suivent désormais le contrat
(E-10 création de tag, E-16 publications par tag, lecture d'une image absente).

### 10.2 Reste à faire

| Sujet | Détail |
| --- | --- |
| Noms historiques | Dossiers `App\Services` et `App\Models` au lieu de `App\Business` et `App\Data\Models` ; noms de relations (`users`, `posts`, `tag_post`…) qui forment les clés du JSON. À renommer avec les tests unitaires et une nouvelle version du contrat. |
| Enums non castés | `type`, `level` et `status` restent des chaînes dans les modèles : un cast lèverait une erreur sur des valeurs historiques invalides. Valider d'abord les données (E-13). |
| `preventLazyLoading` | Non activé : des tests unitaires lisent des relations en chargement paresseux. Les repositories chargent déjà toutes les relations utiles. |
| Permissions de route | `EnsureAbility` (capacités des jetons Sanctum) n'est pas encore utile : toutes les routes sont accessibles à tout utilisateur connecté. |
| Écarts fonctionnels | E-05, E-07, E-11, E-12, E-13, E-17, E-19 (SFD §10). |

Chaque Pull Request doit passer la [quality gate](../claude-tasks/quality-gate.md).
