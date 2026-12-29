# Git — EcoGest API

## Origine du dépôt

Ce dépôt (`AugustinSeguin/ecogest-api`) est une **copie sans historique** du backend Laravel
développé dans le cadre d'un projet d'école :

| Dépôt | Rôle |
| --- | --- |
| `O-clock-Meduse/projet-09-ecogest-back` | Dépôt initial du projet d'école |
| `Eco-Gest/Backend-Laravel` | Fork de l'organisation Eco-Gest (suite du projet) |
| `AugustinSeguin/ecogest-api` | **Ce dépôt** — copie personnelle, repartie de zéro |

L'historique Git des dépôts précédents (≈ 220 commits) **n'a volontairement pas été repris** :
il pouvait contenir des secrets committés par erreur (fichiers `.env`, clés, mots de passe).
Le premier commit de ce dépôt contient uniquement l'état du code de la branche `develop`
au moment de la copie (commit source `28c018e`), après vérification qu'aucun secret n'y figure.

Fichiers retirés lors de la copie :

- `docker/redis/dump.rdb` — dump de données Redis locales ;
- `config/scribe.php.bak` — sauvegarde inutile de configuration ;
- `storage/oauth-public.key` — clé non utilisée (l'authentification passe par Sanctum).

Le `Makefile` d'origine (déploiement par SSH, installation) a depuis été supprimé : le déploiement passe
par le [pipeline](../pipeline/pipeline.md) et les commandes du projet par les scripts Composer
(`composer test`, `composer api-doc`, `composer quality`).

## Branches

| Branche | Rôle |
| --- | --- |
| `develop` | Branche par défaut, branche d'intégration. Toutes les fonctionnalités y sont fusionnées. |
| `master` | Branche de production. **Chaque push sur `master` déclenche le déploiement**, puis le tag de la version (voir [pipeline](../pipeline/pipeline.md)). On n'y pousse jamais directement : seules les branches `release/<version>` y sont fusionnées, par Pull Request. |
| `feature/<nom>` | Nouvelle fonctionnalité, créée depuis `develop`. |
| `fix/<nom>` | Correction de bug, créée depuis `develop`. |
| `release/<version>` | Préparation d'une version, créée depuis `develop`, puis fusionnée dans `master` par Pull Request. |

> `master` a été créée le 2026-11-15 à partir de l'import initial, avec un commit vide `[skip ci]`
> pour ne pas déclencher de déploiement. La première version déployée est la 2.0.

## Workflow

Une fois par clone, activer le hook qui lance la [quality gate](../claude-tasks/quality-gate.md)
avant chaque push :

```bash
git config core.hooksPath .githooks
```

```bash
# 1. Partir d'un develop à jour
git switch develop
git pull

# 2. Créer sa branche
git switch -c feature/ma-fonctionnalite

# 3. Committer
git add <fichiers>
git commit -m "feat: ajoute la recherche par tag"

# 4. Pousser et ouvrir une Pull Request vers develop
git push -u origin feature/ma-fonctionnalite
```

## Release et mise en production

La version est dans le fichier [`VERSION`](../../VERSION) ([Semantic Versioning](https://semver.org/lang/fr/) :
`MAJEUR.MINEUR.CORRECTIF`). Le tag `v<version>` est créé par le pipeline après un déploiement réussi ;
un tag existant n'est jamais déplacé.

```bash
# 1. Créer la release depuis un develop à jour
git switch develop && git pull
git switch -c release/2.1

# 2. Mettre à jour VERSION et CHANGELOG.md, committer, pousser
git push -u origin release/2.1
```

3. Ouvrir une Pull Request `release/2.1` → `master` (la quality gate s'exécute). Sa fusion déclenche le
   déploiement, puis le tag `v2.1.0`.
4. Reporter la release dans `develop` (Pull Request `master` → `develop`) pour que `VERSION` et
   `CHANGELOG.md` y soient à jour.

## Convention de commits

Format inspiré de [Conventional Commits](https://www.conventionalcommits.org/fr/) :

```
<type>: <description courte à l'impératif>
```

| Type | Usage |
| --- | --- |
| `feat` | Nouvelle fonctionnalité |
| `fix` | Correction de bug |
| `docs` | Documentation |
| `refactor` | Refactorisation sans changement de comportement |
| `test` | Ajout / modification de tests |
| `chore` | Maintenance, dépendances, configuration |
| `ci` | Pipeline GitHub Actions |

## Secrets : règles à respecter

- **Ne jamais committer** de fichier `.env`, de clé privée, de mot de passe ou de token.
- Les valeurs sensibles vivent :
  - en local dans `.env` (ignoré par Git, copié depuis `.env.example`) ;
  - en production dans les **secrets GitHub Actions** (voir [pipeline](../pipeline/pipeline.md)).
- `.env.example` ne contient que des **noms** de variables et des valeurs non sensibles.
- Le `.gitignore` exclut `.env`, `.env.*` (sauf `.env.example`), `*.key`, `*.pem`, `*.bak`,
  `/vendor/`, `/storage/` et le dump Redis.

Vérifier avant de committer :

```bash
git status
git diff --cached
```

### En cas de secret committé par erreur

1. **Révoquer / changer le secret immédiatement** (mot de passe BDD, clé API, clé SSH…).
   Le supprimer du code ne suffit pas : il reste dans l'historique et a pu être copié.
2. Retirer le fichier du suivi : `git rm --cached <fichier>` puis l'ajouter au `.gitignore`.
3. Si le commit a été poussé, réécrire l'historique (ex. `git filter-repo`) puis
   `git push --force` — à coordonner avec les autres contributeurs.

## Fichiers liés à Git dans le dépôt

| Fichier | Rôle |
| --- | --- |
| `.gitignore` | Fichiers exclus du versionnement |
| `storage/**/.gitignore`, `bootstrap/cache/.gitignore`, `database/.gitignore` | Gardent l'arborescence des dossiers tout en ignorant leur contenu |
| `docker/redis/.gitkeep` | Garde le dossier de données Redis vide dans Git |
| `.github/workflows/deploy.yml` | Pipeline de déploiement (voir [pipeline](../pipeline/pipeline.md)) |

> Le dossier `/storage/` est ignoré par `.gitignore`, mais ses fichiers `.gitignore` internes
> sont suivis. Pour les ajouter à nouveau si besoin : `git add -f storage/`.
