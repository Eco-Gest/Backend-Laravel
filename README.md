# EcoGest — API

API REST d'EcoGest, réseau social des gestes écologiques : publications (actions et défis), participations,
points, trophées et badges, abonnements, notifications. Laravel 13, PHP 8.5, PostgreSQL, architecture n-tiers.

## Documentation

- [Spécifications fonctionnelles (SFD)](docs/functionnal-spec/spec.md)
- [Contrat d'API (OpenAPI)](docs/api/README.md)
- [Architecture technique](docs/technical-spec/architecture.md)
- [Conventions PHP / Laravel](docs/claude-tasks/conventions-php.md)
- [Quality gate (contrôles avant push)](docs/claude-tasks/quality-gate.md)
- [Git : origine du dépôt, branches, conventions, secrets](docs/git/git.md)
- [Pipeline CI/CD et secrets GitHub](docs/pipeline/pipeline.md)
- [Préparation du VPS de production](docs/pipeline/deploy.md)
- [Journal des versions](CHANGELOG.md) — version courante dans [`VERSION`](VERSION)

## Démarrer en local

Tout passe par Docker (`docker compose`) : PHP 8.5 dans le conteneur `app`, PostgreSQL dans `db`.

```bash
cp .env.example .env
```

Renseigner dans `.env` le mot de passe de la base (`DB_PASSWORD`) et la clé applicative `API_KEY` :

```bash
php -r 'echo bin2hex(random_bytes(32)), PHP_EOL;'
```

```bash
docker compose up -d
```

```bash
docker compose exec app composer install
```

```bash
docker compose exec app php artisan key:generate
```

```bash
docker compose exec app php artisan migrate:fresh --seed
```

```bash
docker compose exec app php artisan storage:link
```

```bash
git config core.hooksPath .githooks
```

| Service | URL |
| --- | --- |
| API | http://localhost:8080/api |
| Documentation de l'API (sans clé si `APP_ENV=local`) | http://localhost:8080/api-doc |
| Adminer | http://localhost:9081 |

Chaque appel à `/api` doit porter le header `X-API-KEY` ; les routes authentifiées attendent aussi
`Authorization: Bearer <access_token>` (jeton renvoyé par `POST /api/login`).

## Commandes

| Commande (dans le conteneur `app`) | Rôle |
| --- | --- |
| `composer test` | Tests unitaires et de fonctionnalité (base `ecogest_test`) |
| `composer api-doc` | Régénère le contrat OpenAPI depuis les annotations des contrôleurs |
| `composer quality` | Quality gate sur tout le code (lancée par le hook pre-push et la CI) |

Les e-mails de développement peuvent être consultés avec [Mailtrap](https://mailtrap.io) (variables `MAIL_*`).
