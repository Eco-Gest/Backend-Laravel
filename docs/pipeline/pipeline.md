# Pipeline CI/CD — EcoGest API

Fichier : [`.github/workflows/deploy.yml`](../../.github/workflows/deploy.yml)

## Déclenchement

Le pipeline **Deploy to VPS** se lance à chaque `push` sur la branche `master`, c'est-à-dire à la fusion
d'une Pull Request `release/<version>` → `master` (voir [Git](../git/git.md#release-et-mise-en-production)).
Un push sur `develop` ou sur une autre branche ne déclenche rien. Un commit dont le message contient
`[skip ci]` ne déclenche pas non plus le pipeline.

## Étapes

1. **Checkout** du code (`actions/checkout`).
2. **Copie vers le VPS** : la clé SSH est écrite dans `~/.ssh/id_rsa` du runner, l'hôte est
   ajouté aux `known_hosts`, le dossier `/var/www/ecogest/backend` est créé si besoin,
   puis le code est synchronisé avec `rsync` (sans `.git`, `.github`, `node_modules`, `vendor`).
3. **Commandes distantes** (`appleboy/ssh-action`) dans `/var/www/ecogest/backend` :
   1. génération du fichier `.env` à partir des secrets GitHub ;
   2. **sauvegarde de la base** (`scripts/backup-database.sh`), avant toute modification ;
   3. `docker compose -f docker-compose.prod.yml up -d --build --remove-orphans` ;
   4. `php artisan migrate --force` ;
   5. `php artisan config:cache`, `route:cache`, `view:cache`.

   Une étape en échec arrête le déploiement : sans sauvegarde, rien n'est modifié.
4. **Tag de version** : si le tag `v<contenu de VERSION>` n'existe pas, il est créé sur le commit déployé
   et poussé (`permissions: contents: write`, jeton `GITHUB_TOKEN` du workflow). Un tag existant n'est
   jamais déplacé : pensez à incrémenter `VERSION` à chaque release.

Le `.env` de production n'existe **que sur le VPS** : il est réécrit à chaque déploiement
et n'est jamais committé.

## Secrets GitHub à créer

GitHub → dépôt `ecogest-api` → **Settings** → **Secrets and variables** → **Actions**
→ onglet **Secrets** → **New repository secret**.

Le workflow lit tout via `secrets.*` : il faut donc créer des **secrets** (pas des « variables »).

### Accès au VPS — obligatoires

| Secret | Description | Exemple |
| --- | --- | --- |
| `VPS_IP` | IP (ou nom d'hôte) du VPS | `203.0.113.10` |
| `VPS_USER` | Utilisateur SSH | `debian` |
| `SSH_PRIVATE_KEY` | Clé privée SSH complète (lignes `-----BEGIN…` / `-----END…` incluses). Sa clé publique doit être dans `~/.ssh/authorized_keys` du VPS. | — |

### Application Laravel — obligatoires

| Secret | Variable `.env` | Description | Exemple |
| --- | --- | --- | --- |
| `APP_NAME` | `APP_NAME` | Nom de l'application | `Ecogest` |
| `APP_KEY` | `APP_KEY` | Clé de chiffrement Laravel : `php artisan key:generate --show` | `base64:…` |
| `APP_URL` | `APP_URL` | URL publique de l'API | `https://api.mondomaine.com` |
| `API_KEY` | `API_KEY` | Clé attendue dans le header `X-API-KEY` de chaque appel (middleware `EnsureApiKey`, comparaison à temps constant). Générer avec `php -r 'echo bin2hex(random_bytes(32)), PHP_EOL;'`. **Sans elle, toutes les routes répondent 403.** | — |

### Base de données PostgreSQL — obligatoires

| Secret | Variable `.env` | Description | Exemple |
| --- | --- | --- | --- |
| `DB_HOST` | `DB_HOST` | Hôte PostgreSQL. La BDD tourne sur le VPS hors Docker. | `host.docker.internal` |
| `DB_PORT` | `DB_PORT` | Port | `5432` |
| `DB_DATABASE` | `DB_DATABASE` | Nom de la base | `ecogest` |
| `DB_USERNAME` | `DB_USERNAME` | Utilisateur | `ecogest` |
| `DB_PASSWORD` | `DB_PASSWORD` | Mot de passe | — |

### E-mails — nécessaires pour recevoir les signalements

| Secret | Variable `.env` | Description | Défaut |
| --- | --- | --- | --- |
| `MAIL_HOST` | `MAIL_HOST` | Serveur SMTP. **Sans lui, les e-mails sont seulement écrits dans les logs** | — |
| `MAIL_USERNAME` | `MAIL_USERNAME` | Compte SMTP | — |
| `MAIL_PASSWORD` | `MAIL_PASSWORD` | Mot de passe SMTP (sans apostrophe `'`) | — |
| `MAIL_PORT` | `MAIL_PORT` | `587` (STARTTLS) ou `465` (TLS) | `587` |
| `MAIL_FROM_ADDRESS` | `MAIL_FROM_ADDRESS` | Expéditeur, autorisé par le serveur SMTP | `MAIL_USERNAME` |
| `REPORT_EMAIL` | `REPORT_EMAIL` | Destinataire des signalements | `report@ecogest.dev` |

### Pusher (temps réel et notifications push) — optionnels

| Secret | Variable `.env` | Description |
| --- | --- | --- |
| `PUSHER_APP_ID` | `PUSHER_APP_ID` | ID de l'app Pusher Channels |
| `PUSHER_APP_KEY` | `PUSHER_APP_KEY` | Clé Pusher Channels |
| `PUSHER_APP_SECRET` | `PUSHER_APP_SECRET` | Secret Pusher Channels |
| `PUSHER_APP_CLUSTER` | `PUSHER_APP_CLUSTER` | Cluster (ex. `eu`, `mt1`) |
| `PUSHER_BEAMS_INSTANCE_ID` | `PUSHER_BEAMS_INSTANCE_ID` | Instance Pusher Beams (notifications push mobile) |
| `PUSHER_BEAMS_SECRET_KEY` | `PUSHER_BEAMS_SECRET_KEY` | Clé secrète Pusher Beams |

Si `PUSHER_APP_KEY` est absent, le pipeline écrit `PUSHER_APP_KEY=null` et
`BROADCAST_DRIVER=log` : l'application démarre, mais sans temps réel.
Sinon `BROADCAST_DRIVER=pusher`.

Si `PUSHER_BEAMS_INSTANCE_ID` ou `PUSHER_BEAMS_SECRET_KEY` est absent, les notifications push mobiles
sont ignorées (un message est écrit dans les logs) ; les notifications en base et en temps réel
fonctionnent normalement.

### Valeurs fixées par le pipeline (pas de secret à créer)

| Variable `.env` | Valeur |
| --- | --- |
| `APP_ENV` | `production` |
| `APP_DEBUG` | `false` |
| `LOG_CHANNEL` | `stack` |
| `DB_CONNECTION` | `pgsql` |
| `PUSHER_SCHEME` | `https` |
| `PUSHER_PORT` | `443` |
| `BROADCAST_DRIVER` | `pusher` ou `log` (voir ci-dessus) |

### Récapitulatif

```
Obligatoires (12) : VPS_IP, VPS_USER, SSH_PRIVATE_KEY,
                    APP_NAME, APP_KEY, APP_URL, API_KEY,
                    DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD
E-mails      (6)  : MAIL_HOST, MAIL_USERNAME, MAIL_PASSWORD, MAIL_PORT, MAIL_FROM_ADDRESS, REPORT_EMAIL
Optionnels   (6)  : PUSHER_APP_ID, PUSHER_APP_KEY, PUSHER_APP_SECRET, PUSHER_APP_CLUSTER,
                    PUSHER_BEAMS_INSTANCE_ID, PUSHER_BEAMS_SECRET_KEY
```

## Sauvegardes de la base

Chaque déploiement crée `/var/www/ecogest/backups/ecogest-<date>.dump`, lisible par le seul utilisateur
SSH. Les 10 dernières sont gardées. Elles sont sur le même VPS que la base : en copier régulièrement
une ailleurs.

Restaurer une sauvegarde **remplace** les données actuelles :

```bash
cd /var/www/ecogest/backend
docker run --rm -i --env-file .env --add-host host.docker.internal:host-gateway postgres:18-alpine \
  sh -c 'PGPASSWORD="$DB_PASSWORD" pg_restore --clean --if-exists --no-owner -h "$DB_HOST" -p "$DB_PORT" -U "$DB_USERNAME" -d "$DB_DATABASE"' \
  < ../backups/ecogest-<date>.dump
```

## Limites connues

- **Mot de passe oublié** : l'e-mail part, mais son texte annonce que la fonction n'est pas disponible
  (`resources/views/emails/resetPasswordNotAvailable.blade.php`).
- **Versions d'actions** : `actions/checkout@v2` est ancienne et `appleboy/ssh-action@master`
  n'est pas figée sur une version. À mettre à jour (`actions/checkout@v4`, tag précis pour ssh-action).
- **`StrictHostKeyChecking=no`** est utilisé pour SSH : pratique mais n'empêche pas une attaque
  de type « man-in-the-middle ».
- **Pas de tests** dans le pipeline de déploiement : ils sont lancés par la CI `quality.yml` sur
  chaque Pull Request (voir [quality gate](../claude-tasks/quality-gate.md)), pas avant le déploiement.

## Image Docker de production

`docker/app/Dockerfile.prod` : PHP **8.5** (`php:8.5-fpm`, OPcache intégré), dépendances installées
sans les outils de développement (`composer install --no-dev` : ni Scribe, ni Faker, ni Tinker en production). Le fichier `.dockerignore` exclut
du contexte de build `.env`, `vendor/`, `.git` et les fichiers générés : aucun secret n'est copié
dans l'image, le `.env` écrit par le pipeline est fourni au conteneur à l'exécution (`env_file`).

## Préparer le VPS

Installation de Docker, dossier de destination et reverse proxy Nginx + SSL :
voir [deploy.md](deploy.md).

## Premier déploiement

1. Préparer le VPS ([deploy.md](deploy.md)).
2. Créer les secrets ci-dessus.
3. Fusionner la Pull Request `release/2.0` → `master` (la branche `master` existe déjà, voir
   [Git](../git/git.md#branches)).
4. Suivre l'exécution dans l'onglet **Actions** du dépôt, puis vérifier le tag `v2.0.0`.
