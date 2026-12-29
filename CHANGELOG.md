# Journal des versions

Format : [Keep a Changelog](https://keepachangelog.com/fr/1.1.0/), versions en
[Semantic Versioning](https://semver.org/lang/fr/). La version courante est dans [`VERSION`](VERSION).

## [Non publié]

### Changé

- Suivre un compte public abonne immédiatement ; une demande n'est créée que pour un compte privé.
- La notification « demande acceptée » est envoyée au demandeur (E-06).

### Sécurité

- 17 dépendances mises à jour (79 avis de sécurité).
- Ancienne URL de base de données retirée de `config/database.php`.

### Production

- Adresse des visiteurs lue derrière les reverse proxys : chacun a sa propre limite de débit.
- Images : limite séparée de 600 par minute.
- Le pipeline configure l'envoi d'e-mails et sauvegarde la base avant chaque migration.
- `storage` accessible en écriture au démarrage du conteneur.

## [2.0.0] — 2026-11-15

Première version publiée depuis ce dépôt. Changements par rapport à l'import initial du projet.

### Changé — rupture

- Routes supprimées, elles répondent **405** : écritures des points par catégorie et des trophées
  (`POST|PUT|DELETE /api/users/{userId}/categories-points…`, `…/trophies…`) et suppression d'un tag
  (`DELETE /api/tags/{id}`). Points et trophées sont calculés par le serveur.
- `POST /api/users/{userId}/subscribe` répond **400** si l'on a bloqué l'utilisateur.
- Les erreurs 404 ne révèlent plus le nom des classes internes : `{"message": "Not Found"}`.
- Champs ignorés : `badge_id` à la modification du profil, `image` à la modification d'une
  publication (passer par l'envoi d'image).

### Sécurité

- Jeton de réinitialisation du mot de passe vérifié, haché, à usage unique, valable 60 minutes (E-01).
- Commentaires modifiables et supprimables par leur seul auteur (E-02) ; images modifiables par leur
  seul propriétaire (E-03).
- Lecture d'images limitée au dossier public : `GET /api/image/../../.env` renvoyait le `.env` (E-04).
- Clé API comparée à temps constant ; limitation de débit sur connexion, inscription et mot de passe
  oublié (10/min par IP) ; plus de session web ouverte par la connexion.
- PHP 8.5 et Laravel 13 : aucune dépendance vulnérable (`composer audit`).

### Corrigé

- `GET /api/posts-by-tag/{tag}`, `POST /api/tags` et la lecture d'une image absente ne répondent plus
  500 (E-16, E-10).
- Contraintes d'unicité en base (likes, participations, points, relations, tags) ; doublons existants
  fusionnés par la migration.

### Technique

- Architecture n-tiers : contrôleurs fins, Form Requests, API Resources, services et repositories
  derrière des interfaces, DTO, injection de dépendances.
- Contrat OpenAPI généré par Scribe (`docs/api`), documentation fonctionnelle et technique (`docs/`).
- Quality gate en mode strict (hook pre-push et CI) : Pint, PHPStan niveau 8, PHPMD, Psalm, Gitleaks,
  tests (couverture ≥ 85 %, 99 % atteints).
- Déploiement sur `master` uniquement, tag de version créé par le pipeline.

[2.0.0]: https://github.com/AugustinSeguin/ecogest-api/releases/tag/v2.0.0
