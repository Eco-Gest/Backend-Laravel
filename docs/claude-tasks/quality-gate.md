# Quality gate — EcoGest API

**Règle : aucun push n'est autorisé si un seul contrôle de cette page échoue.**

Elle s'applique à tout le monde : développeurs et agents (Claude). Il n'y a pas d'exception
« petite modification », pas de `git push --no-verify`, pas de contrôle désactivé pour « faire passer ».

| Exigence | Contrôle bloquant |
| --- | --- |
| Pas de code smell | Pint, Larastan, PHPMD : **0 erreur** |
| Pas de faille de sécurité | `composer audit`, Psalm (analyse de *taint*), règles de sécurité PHPStan, Gitleaks : **0 alerte** |
| Couverture de tests | **≥ 85 %** des lignes de `app/` (plancher de non-régression) |
| Pas de warning ni d'erreur | Tous les outils à 0, tests sans warning / deprecation / notice / test risqué |

> **Mode strict en vigueur** (depuis le 2026-11-15) : chaque contrôle porte sur **tout le code**, quels
> que soient les fichiers modifiés par la branche (voir §6).

> **Aucune exception de sécurité en vigueur** : les exceptions temporaires liées à Laravel 10 ont été
> levées par la montée en PHP 8.5 / Laravel 13 (voir §7).

Documents liés : [conventions PHP / Laravel](conventions-php.md) ·
[architecture](../technical-spec/architecture.md) · [Git](../git/git.md)

---

## 1. Les contrôles

`composer quality` (script `scripts/quality.sh`) exécute les contrôles 1 à 6, 8 et 9 dans le conteneur `app` (PHP 8.5), du plus rapide
au plus lent. Le contrôle 7 (Gitleaks) et le lint du contrat s'exécutent hors du conteneur, dans le
hook et la CI.

| # | Contrôle | Outil | Critère de succès |
| --- | --- | --- | --- |
| 1 | Validité de Composer | `composer validate --strict` | Code de sortie 0 |
| 2 | Style | Laravel Pint | Aucun fichier à reformater |
| 3 | Analyse statique | Larastan niveau 8 + phpstan-disallowed-calls | 0 erreur |
| 4 | Code smells | PHPMD | 0 violation |
| 5 | Dépendances vulnérables | `composer audit --locked` | 0 vulnérabilité, 0 paquet abandonné |
| 6 | Failles dans le code | Psalm `--taint-analysis` + règles de sécurité PHPStan (contrôle 3) | 0 erreur |
| 7 | Secrets | Gitleaks (historique Git complet) | 0 secret détecté |
| 8 | Tests + couverture | PHPUnit + PCOV | Tous les tests verts, couverture ≥ 85 % |
| 9 | Contrat d'API | `composer api-doc` + `git diff`, lint Redocly | Contrat à jour, 0 erreur de lint |

### 1.1 Pas de code smell

| Outil | Configuration | Ce qu'il détecte |
| --- | --- | --- |
| **Laravel Pint** | `pint.json` (preset PER, voir [conventions §2](conventions-php.md#2-style-et-formatage)) | Style, imports inutilisés, `declare(strict_types=1)` manquant, comparaisons non strictes, classes non `final` |
| **Larastan** (PHPStan pour Laravel) | `phpstan.neon`, **niveau 8** | Erreurs de type, propriétés ou méthodes inexistantes, `null` non géré, code mort, appels Eloquent invalides |
| **phpstan-disallowed-calls** | `phpstan.neon` | `dd()`, `dump()`, `var_dump()`, `print_r()`, `ray()` ; `env()` hors `config/` ; helpers globaux (`auth()`, `request()`, `app()`, `now()`…) et façades (`Illuminate\Support\Facades\*`) dans `app/Services`, `app/Repositories` et `app/Models` |
| **PHPMD** | `phpmd.xml` : `cleancode`, `codesize`, `design`, `naming`, `unusedcode` | Méthodes et classes trop longues ou complexes, trop de paramètres, `else` évitables, variables et paramètres inutilisés, noms trop courts |

Seuils PHPMD alignés sur les [conventions §6](conventions-php.md#6-fonctions-et-méthodes) :

| Règle | Seuil |
| --- | --- |
| `CyclomaticComplexity` | 10 |
| `ExcessiveMethodLength` | 40 lignes |
| `ExcessiveClassLength` | 300 lignes |
| `ExcessiveParameterList` | 4 paramètres maximum |
| `CouplingBetweenObjects` | 13 |

`StaticAccess` (PHPMD) est désactivé : les appels statiques légitimes (enums, `Rule::`, façades dans
la couche présentation) le déclencheraient. L'interdiction des statiques et façades dans les couches
métier et données est contrôlée par PHPStan.

Pas de *baseline* PHPStan ni de `@phpstan-ignore` / `@SuppressWarnings` sans justification écrite
dans le code **et** validée en revue de la Pull Request.

Suppressions PHPMD en place (refonte n-tiers), chacune justifiée dans le docblock :

| Règle | Où | Raison |
| --- | --- | --- |
| `ExcessiveParameterList` | DTO (`app/Services/DTO`) | Un paramètre de constructeur par champ du DTO |
| `ExcessiveParameterList` | Services à plus de 5 dépendances | Une dépendance par paramètre, 10 au plus (conventions §6) |
| `CouplingBetweenObjects` | `PostService`, `NotificationService`, `UserService`, `AuthService` | Orchestration de plusieurs repositories derrière leurs interfaces |
| `LongMethodName`, `CamelCaseMethodName` | `UserPointService::updateUserCurrentPointCategoryPostUpdated()`, `Tag::tag_post()` | Noms historiques appelés par les tests unitaires, qui ne doivent pas changer |

Quand une **dépendance** a un docblock erroné, on le corrige par un *stub* PHPStan dans `stubs/`
(déclaré dans `phpstan.neon` → `stubFiles`), commenté avec la raison, plutôt que d'ignorer l'erreur.

### 1.2 Pas de faille de sécurité

| Outil | Configuration | Ce qu'il détecte |
| --- | --- | --- |
| **`composer audit`** | — | Dépendances avec une vulnérabilité connue, paquets abandonnés |
| **Psalm `--taint-analysis`** + `psalm/plugin-laravel` 4 | `psalm.xml` (niveau 8 : seules les failles comptent, le typage est couvert par PHPStan) | Données venant de l'utilisateur (`Request`…) qui atteignent une requête SQL, un chemin de fichier, une réponse HTML, une commande shell sans être nettoyées |
| **Règles de sécurité PHPStan** | `phpstan.neon` (fichiers `disallowed-*-calls.neon` de l'extension) | Fonctions dangereuses (`eval`, `extract`…), d'exécution (`exec`, `shell_exec`, `system`…), non sûres (`md5`, `sha1`, `rand`, `unserialize`…) et comparaisons lâches (`in_array` sans `true`…) |
| **Gitleaks** | `.gitleaks.toml` (règles par défaut + exclusions justifiées) | Clé, jeton, mot de passe ou clé privée dans l'historique Git |
| **Revue** | — | Contrôle d'accès aux ressources, *mass assignment*, upload : liste des [conventions §10](conventions-php.md#10-sécurité) |

Les contrôles d'accès (« seul l'auteur peut modifier ») ne sont pas détectables par un outil :
chacun DOIT avoir un test fonctionnel qui vérifie le **403**.

> Limite connue : Psalm ne suit pas les **paramètres de route** (ex. `{path}` de `GET /api/image/{path}`,
> écart E-04), seulement les entrées lues sur `Request`. Ces cas relèvent de la revue et des tests.

### 1.3 Couverture de tests

- Mesurée par PHPUnit avec **PCOV** (installé dans l'image `docker/app`) sur le dossier `app/`
  (balise `<source>` de `phpunit.xml`).
- **Plancher : 85 % des lignes** de `app/` (`COVERAGE_MIN` de `scripts/quality.sh`), atteint lors de
  la montée de version (92 % au 2026-11-11, 99 % après la refonte n-tiers). Il protège contre la
  régression : un push qui le fait passer sous 85 % est refusé.
- Le code non testable n'est pas exclu pour gonfler le chiffre : une exclusion se justifie en revue.
- La couverture ne remplace pas la pertinence : chaque règle de gestion de la SFD (RG-xx) et chaque
  cas d'erreur (401, 403, 404, 409, 422) a son test.
- Les tests utilisent une base dédiée, **`ecogest_test`** (`phpunit.xml`), réinitialisée à chaque
  test (`RefreshDatabase` + seeders). Ne jamais pointer les tests sur la base de développement.

### 1.4 Pas de warning ni d'erreur

- Tous les outils terminent avec le code de sortie **0**.
- PHPUnit échoue sur tout signal (`phpunit.xml`) : `failOnWarning`, `failOnRisky`,
  `failOnDeprecation`, `failOnNotice`, `failOnEmptyTestSuite`.
- Lint Redocly du contrat : 0 erreur. Les 4 avertissements connus sont documentés dans
  [docs/api/README.md](../api/README.md#points-dattention) (chemins ambigus imposés par les routes
  existantes, licence, serveur local).

---

## 2. Quand et comment c'est appliqué

```mermaid
flowchart LR
    A[Commit local] --> B["git push"]
    B --> C{"Hook pre-push<br/>composer quality + Gitleaks + Redocly"}
    C -- "échec" --> X["❌ Push refusé"]
    C -- "succès" --> D["Branche sur GitHub"]
    D --> E{"GitHub Actions<br/>quality.yml"}
    E -- "échec" --> Y["❌ PR non fusionnable"]
    E -- "succès" --> F["Revue de la PR"]
    F --> G["Fusion dans develop"]
```

Trois niveaux, car un hook local peut être contourné :

| Niveau | Mécanisme | Rôle |
| --- | --- | --- |
| **Local** | `.githooks/pre-push` | Retour rapide, avant que le code ne quitte la machine |
| **CI** | `.github/workflows/quality.yml`, sur chaque Pull Request vers `develop` et `master` | Garantie indépendante du poste |
| **Dépôt** | Protection des branches `develop` et `master` (§5) | Rend la fusion impossible si la CI échoue |

La CI n'utilise pas l'image Docker : `shivammathur/setup-php` installe PHP sur le runner avec des
extensions en plus, dont `pdo_mysql`. Du code qui ne s'exécute qu'avec l'une d'elles peut donc
lever une dépréciation en CI seulement, et faire échouer les tests (exemple : la constante
`PDO::MYSQL_ATTR_SSL_CA` de `config/database.php`, dépréciée en PHP 8.5, remplacée par
`Pdo\Mysql::ATTR_SSL_CA`).

---

## 3. Commandes

| Commande | Où | Rôle |
| --- | --- | --- |
| `composer quality` | Conteneur `app` | Contrôles 1 à 6, 8 et 9 sur tout le code |
| `vendor/bin/pint` | Conteneur `app` | Corrige le style avant de relancer la gate |
| `.githooks/pre-push` | Hôte | Tout le contrôle avant push, lançable à la main |

Depuis l'hôte :

```bash
docker compose run --rm --user "$(id -u):$(id -g)" -e HOME=/tmp app composer quality
```

Le script s'arrête à la première commande en échec : on corrige, on relance tout.

---

## 4. Procédure avant de pousser (développeur ou agent)

1. Lancer `.githooks/pre-push` (ou laisser le hook le faire au `git push`).
2. Si un contrôle échoue : **corriger la cause**, pas le symptôme. Interdit pour faire passer
   le contrôle :
   - désactiver une règle, baisser un niveau ou un seuil ;
   - ajouter un `@phpstan-ignore`, `@SuppressWarnings`, une *baseline* ;
   - exclure un fichier de l'analyse ou de la couverture ;
   - ajouter une exception de sécurité (§7) ou une exclusion Gitleaks sans accord explicite de l'utilisateur ;
   - supprimer ou marquer `skipped` un test qui échoue ;
   - écrire des tests sans assertion pour gagner de la couverture.
3. Relancer jusqu'à ce que **tout** passe.
4. Pousser sur une branche (jamais directement sur `develop` ni `master`) et ouvrir une Pull Request.

**Pour un agent (Claude) :** si un contrôle ne peut pas passer sans enfreindre le point 2, ou si un
outil n'est pas installé, **ne pas pousser**. Rendre la main à l'utilisateur en indiquant le
contrôle en échec, la sortie de l'outil et la correction proposée.

---

## 5. Installation sur un poste et sur le dépôt

### Sur chaque clone

```bash
git config core.hooksPath .githooks
```

```bash
docker compose build app
```

La base `ecogest_test` est créée au premier démarrage du conteneur `db`
(`POSTGRES_MULTIPLE_DATABASES`). Si la base de développement existait déjà, la créer à la main :

```bash
docker exec pgsql sh -c 'createdb -U "$POSTGRES_USER" ecogest_test'
```

### Sur GitHub (une fois, par le propriétaire du dépôt)

Settings → Branches → **Add branch ruleset** (ou *branch protection rule*) pour `develop` et `master` :

- *Require a pull request before merging* ;
- *Require status checks to pass* → cocher **`quality`** (apparaît après la première exécution du workflow) ;
- *Block force pushes* ;
- ne pas autoriser le contournement par les administrateurs.

---

## 6. Portée des contrôles : historique

| Date | Portée |
| --- | --- |
| 2026-11-11 | **Mode transitoire** : style, analyse statique, code smells et couverture limités aux fichiers modifiés par la branche (≥ 80 % de couverture par fichier), le temps de migrer le code existant vers l'architecture cible. |
| 2026-11-15 | **Mode strict** : la refonte n-tiers étant terminée, tous les contrôles portent sur tout le code (`app/`, `bootstrap/app.php`, `config/`, `database/`, `routes/`, `tests/`). Les migrations historiques ont été reformatées par Pint, sans changement de schéma. |

---

## 7. Exceptions de sécurité

**Aucune exception en vigueur.** `composer.json` ne contient aucune règle `config.policy` d'alerte ignorée.

Historique :

| Date | Événement |
| --- | --- |
| 2026-11-11 | Laravel 10 n'a plus de correctifs de sécurité. Mise à jour des dépendances dans leurs contraintes et retrait de `laravel/passport` (inutilisé) : 64 alertes → 4, toutes sur `laravel/framework` 10. Ces 4 alertes (dont une injection CRLF via la règle `email`, à laquelle EcoGest était exposé) et le paquet abandonné `spatie/data-transfer-object` (Scribe 4) sont ignorés nominativement jusqu'au 2026-12-31. |
| 2026-11-11 | Montée en PHP 8.5 / Laravel 13, Scribe 5 (branche `tech/upgrade-project`) : **0 alerte**, exceptions supprimées, Psalm réactivé. |

Règles :

- aucune exception sans accord explicite de l'utilisateur, avec raison, exposition et échéance ;
- une nouvelle alerte sur une dépendance **bloque** la gate : on met à jour la dépendance.
