# Spécifications Fonctionnelles Détaillées (SFD) — EcoGest API

| | |
| --- | --- |
| **Projet** | EcoGest |
| **Composant** | API backend (PHP 8.5, Laravel 13 / PostgreSQL) |
| **Dépôt** | `AugustinSeguin/ecogest-api` |
| **Version du document** | 1.0 |
| **Statut** | Rétro-documentation de l'existant (état du code au commit initial) |

---

## Sommaire

1. [Introduction](#1-introduction)
2. [Présentation générale](#2-présentation-générale)
3. [Acteurs et droits](#3-acteurs-et-droits)
4. [Règles de gestion transverses](#4-règles-de-gestion-transverses)
5. [Spécifications fonctionnelles par module](#5-spécifications-fonctionnelles-par-module)
6. [Système de gamification](#6-système-de-gamification)
7. [Notifications](#7-notifications)
8. [Modèle de données](#8-modèle-de-données)
9. [Exigences non fonctionnelles](#9-exigences-non-fonctionnelles)
10. [Écarts et anomalies constatés](#10-écarts-et-anomalies-constatés)
11. [Glossaire](#11-glossaire)

---

## 1. Introduction

### 1.1 Objet du document

Ce document décrit le comportement fonctionnel attendu de l'API EcoGest : les fonctionnalités
offertes, les règles de gestion appliquées, les données manipulées et les contrôles d'accès.
Il sert de référence pour le développement, les tests et la maintenance.

Il a été rédigé **à partir du code existant**. La section [10](#10-écarts-et-anomalies-constatés)
liste les écarts entre le comportement attendu et le comportement réellement implémenté.

### 1.2 Périmètre

**Inclus** : l'API REST consommée par les clients EcoGest (application mobile Flutter, front web
Vue.js), les notifications, la gamification, les pages web légales.

**Exclus** : les interfaces clientes, l'infrastructure (voir [pipeline](../pipeline/pipeline.md)).

### 1.3 Documents de référence

| Document | Emplacement |
| --- | --- |
| README (installation locale) | [`README.md`](../../README.md) |
| Git | [`docs/git/git.md`](../git/git.md) |
| Pipeline et secrets | [`docs/pipeline/pipeline.md`](../pipeline/pipeline.md) |
| Documentation technique des endpoints (Scribe) | `/api-doc` sur l'instance déployée |

---

## 2. Présentation générale

### 2.1 Contexte

EcoGest est un **réseau social de l'écologie au quotidien**. Il encourage les utilisateurs à
adopter des gestes éco-responsables en les partageant avec une communauté et en les rendant
ludiques (points, badges, trophées).

Le projet est né comme projet de fin de formation (école O'clock), puis a été poursuivi
(publication sur Google Play).

### 2.2 Concept

Un utilisateur publie deux types de contenus :

- une **action** (« geste ») : un geste ponctuel déjà réalisé (ex. « J'ai pris le vélo pour aller
  au travail »). Elle rapporte des points immédiatement ;
- un **défi** (« challenge ») : un engagement sur une période (date de début et de fin) que
  d'autres utilisateurs peuvent rejoindre. Les points sont attribués quand le participant
  déclare le défi terminé.

Chaque publication appartient à une **catégorie** (Mobilité, Alimentation…), a un **niveau de
difficulté** et peut porter des **tags**. Les publications s'affichent dans un fil d'actualité
où l'on peut liker, commenter et participer.

Les points accumulés par catégorie débloquent des **trophées** ; le total de points tous
domaines confondus détermine le **badge** (niveau) de l'utilisateur.

### 2.3 Architecture fonctionnelle

```
┌──────────────┐   ┌──────────────┐
│ App mobile   │   │  Front web   │
│  (Flutter)   │   │   (Vue.js)   │
└──────┬───────┘   └──────┬───────┘
       │  HTTPS + X-API-KEY + Bearer token
       └─────────┬────────┘
          ┌──────▼───────┐        ┌──────────────────────┐
          │ EcoGest API  │───────▶│ PostgreSQL           │
          │  (Laravel)   │        └──────────────────────┘
          │              │───────▶ Pusher Channels (temps réel)
          │              │───────▶ Pusher Beams (push mobile)
          │              │───────▶ SMTP (mails)
          └──────────────┘
```

### 2.4 Modules

| Code | Module |
| --- | --- |
| AUTH | Authentification et compte |
| USER | Profil utilisateur |
| POST | Publications (actions et défis) |
| PART | Participation aux défis |
| SOC | Interactions sociales (likes, commentaires) |
| REL | Relations entre utilisateurs (abonnements, blocage) |
| SRCH | Recherche |
| REF | Référentiels (catégories, tags) |
| GAME | Gamification (points, trophées, badges) |
| NOTIF | Notifications |
| MOD | Modération (signalement) |
| MEDIA | Images |
| WEB | Pages légales |

---

## 3. Acteurs et droits

| Acteur | Description |
| --- | --- |
| **Client applicatif** | Application autorisée à appeler l'API (détient la clé `X-API-KEY`). |
| **Visiteur** | Personne non connectée, via un client applicatif. Peut s'inscrire, se connecter, réinitialiser son mot de passe. |
| **Utilisateur** | Personne connectée (jeton Bearer). Accède à toutes les fonctionnalités métier. |
| **Auteur** | Utilisateur créateur d'une publication. Seul autorisé à la modifier ou la supprimer. |
| **Participant** | Utilisateur inscrit à un défi. L'auteur d'une publication en est automatiquement participant. |
| **Abonné (follower)** | Utilisateur dont la demande d'abonnement à un autre utilisateur est approuvée. |
| **Modérateur** | Destinataire des signalements, par e-mail (`report@ecogest.dev`). Pas de rôle dans l'API. |

Il n'existe **pas de rôle administrateur** dans l'API.

---

## 4. Règles de gestion transverses

| ID | Règle |
| --- | --- |
| **RG-T-01** | Tout appel à `/api/*` (sauf la lecture d'images) doit contenir le header `X-API-KEY` égal à la clé configurée côté serveur. Sinon : **403 Access denied**. Si aucune clé n'est configurée côté serveur, tout appel est refusé. |
| **RG-T-02** | En dehors de l'inscription, la connexion et la réinitialisation du mot de passe, tout appel exige un jeton d'authentification `Authorization: Bearer <token>` (Laravel Sanctum). Sinon : **401**. |
| **RG-T-03** | **Compte privé** : le contenu d'un utilisateur dont `is_private = true` (publications, trophées, points, participations, abonnés) n'est visible que par lui-même et par ses abonnés **approuvés**. |
| **RG-T-04** | **Blocage** : si A a bloqué B, B ne voit plus le contenu de A, et A ne voit plus le contenu de B. |
| **RG-T-05** | Les réponses sont au format JSON. Les erreurs métier renvoient `{"error": "..."}` ou `{"message": "..."}` avec le code HTTP adapté (400, 403, 404, 409). |
| **RG-T-06** | Les mots de passe sont stockés hachés (bcrypt). Ils ne sont jamais renvoyés par l'API. |
| **RG-T-07** | **Règle de mot de passe** : au moins 8 caractères, dont une minuscule, une majuscule, un chiffre et un caractère spécial. |

---

## 5. Spécifications fonctionnelles par module

Format de chaque fonctionnalité : identifiant, acteur, endpoint, description, règles de gestion
(RG), cas d'erreur.

### 5.1 AUTH — Authentification et compte

#### F-AUTH-01 — Inscription

| | |
| --- | --- |
| Acteur | Visiteur |
| Endpoint | `POST /api/register` |
| Entrées | `email`, `username`, `password` |
| Sortie | `{ access_token, token_type: "Bearer" }` — l'utilisateur est connecté directement |

| RG | Règle |
| --- | --- |
| RG-AUTH-01 | L'e-mail doit être au format valide (sinon 400) et unique (sinon **409 Email already used**). |
| RG-AUTH-02 | Le pseudo doit faire entre 5 et 29 caractères (sinon 400) et être unique (sinon **409 Username already used**). |
| RG-AUTH-03 | Le mot de passe respecte RG-T-07 (sinon 400). |
| RG-AUTH-04 | À la création, le compte est public et reçoit le badge de départ (« Jeune Pousse »). |

#### F-AUTH-02 — Connexion

| | |
| --- | --- |
| Acteur | Visiteur |
| Endpoint | `POST /api/login` |
| Entrées | `email`, `password` |
| Sortie | `{ access_token, token_type: "Bearer" }` |
| Erreur | **400 Login information is invalid** si les identifiants sont faux |

#### F-AUTH-03 — Changement de mot de passe

| | |
| --- | --- |
| Acteur | Utilisateur |
| Endpoint | `POST /api/change-password` |
| Entrées | `old_password`, `new_password`, `confirm_password` |

| RG | Règle |
| --- | --- |
| RG-AUTH-05 | L'ancien mot de passe doit être correct. |
| RG-AUTH-06 | Le nouveau mot de passe respecte RG-T-07, est différent de l'actuel et égal à `confirm_password`. |
| RG-AUTH-07 | La réponse a toujours le code HTTP 200 ; le résultat est dans le corps : `{ status: 200|400, message, data }`. |

#### F-AUTH-04 — Mot de passe oublié : demande

| | |
| --- | --- |
| Acteur | Visiteur |
| Endpoint | `POST /api/request-reset-password` |
| Entrée | `email` |
| Effet | Un jeton aléatoire (64 caractères) est envoyé par e-mail. Il est enregistré haché, un seul par e-mail : une nouvelle demande remplace la précédente. |
| Erreur | 404 si l'e-mail est inconnu |

#### F-AUTH-05 — Mot de passe oublié : réinitialisation

| | |
| --- | --- |
| Acteur | Visiteur |
| Endpoint | `POST /api/reset-password` |
| Entrées | `token`, `email`, `password`, `confirm_password` |
| Attendu | Le jeton correspond à l'e-mail et le nouveau mot de passe respecte RG-T-07. |

Le jeton est vérifié (comparaison à temps constant), valable **60 minutes** et à **usage unique**. Sinon, la réponse
porte `status` 400 « This password reset token is invalid. » (écart E-12 : code HTTP 200).

### 5.2 USER — Profil utilisateur

#### F-USER-01 — Consulter son profil

`GET /api/me` — Renvoie l'utilisateur connecté avec : badge, trophées, participations,
abonnés, abonnements et `total_point` (somme des points de toutes les catégories).

#### F-USER-02 — Modifier son profil

`PATCH /api/me` — Champs modifiables (tous optionnels) : `email`, `username`, `birthdate`,
`biography`, `position` (localisation), `is_private`, `badge_id`.

| RG | Règle |
| --- | --- |
| RG-USER-01 | Seul l'utilisateur peut modifier son propre profil. |
| RG-USER-02 | Passer `is_private` à `true` applique immédiatement RG-T-03. |

#### F-USER-03 — Supprimer son compte

`DELETE /api/me`

| RG | Règle |
| --- | --- |
| RG-USER-03 | Les **actions** de l'utilisateur sont supprimées. |
| RG-USER-04 | Les **défis** créés par l'utilisateur sont conservés, sans auteur (`author_id = null`), pour ne pas pénaliser les autres participants. |
| RG-USER-05 | Ses commentaires sont conservés sans auteur ; ses likes, participations, points, trophées, relations et jetons sont supprimés. |

#### F-USER-04 — Consulter le profil d'un autre utilisateur

`GET /api/users/{userId}` — Renvoie toujours le pseudo, le badge et le total de points.

| Situation | Trophées, participations, abonnés, abonnements |
| --- | --- |
| Accès autorisé | Visibles |
| Compte privé non suivi, ou l'utilisateur consulté a bloqué le demandeur | Listes vides |
| Le demandeur a bloqué l'utilisateur consulté | Listes vides |

#### F-USER-05 — Historique d'un utilisateur

Tous soumis à RG-T-03 et RG-T-04 (**403** sinon).

| Endpoint | Contenu |
| --- | --- |
| `GET /api/users/{userId}/posts` | Toutes ses participations (actions et défis) |
| `GET /api/users/{userId}/actions` | Ses actions |
| `GET /api/users/{userId}/challenges/completed` | Défis terminés |
| `GET /api/users/{userId}/challenges/in-progress` | Défis non terminés |
| `GET /api/users/{userId}/challenges/next` | Défis non terminés dont la date de début est future |
| `GET /api/users/{userId}/challenges/abandoned` | Défis non terminés dont la date de fin est passée (voir **E-05**) |

### 5.3 POST — Publications

#### F-POST-01 — Fil d'actualité

`GET /api/posts?page=N`

| RG | Règle |
| --- | --- |
| RG-POST-01 | Les publications sont triées de la plus récente à la plus ancienne, **8 par page**. |
| RG-POST-02 | Les publications non visibles (RG-T-03, RG-T-04) sont retirées de la page. Une page peut donc contenir moins de 8 éléments. |
| RG-POST-03 | Chaque publication est renvoyée avec : catégorie, tags, likes, commentaires (avec leurs auteurs), participants, auteur et son badge. |

#### F-POST-02 — Créer une publication

`POST /api/posts`

| Champ | Obligatoire | Règle |
| --- | --- | --- |
| `category_id` | Oui | Catégorie existante (sinon 404) |
| `type` | Oui | `action` ou `challenge` |
| `level` | Oui | `easy`, `medium` ou `hard` |
| `title` | Non | 255 caractères max |
| `description` | Non | Texte |
| `position` | Non | Localisation, 255 caractères max |
| `start_date` / `end_date` | Oui pour un défi | `end_date` ≥ `start_date` |
| `tags` | Non | Liste d'objets `{ label }` |
| `image` | Non | Fichier image |

| RG | Règle |
| --- | --- |
| RG-POST-04 | Un défi sans date de début ou de fin est refusé (**400**). |
| RG-POST-05 | L'auteur devient automatiquement participant de sa publication. |
| RG-POST-06 | Pour une **action** : la participation est marquée terminée et les points sont attribués immédiatement (voir §6), puis le badge est recalculé. |
| RG-POST-07 | Pour un **défi** : aucun point à la création. Les points sont attribués quand le participant termine le défi (F-PART-04). |
| RG-POST-08 | Les tags inexistants sont créés à la volée ; les tags existants sont réutilisés (comparaison exacte du libellé). |

#### F-POST-03 — Consulter une publication

`GET /api/posts/{id}` — Mêmes données que dans le fil. **403** si non visible, **404** si inexistante.

#### F-POST-04 — Modifier une publication

`PATCH /api/posts/{id}`

| RG | Règle |
| --- | --- |
| RG-POST-09 | Seul l'auteur peut modifier (**403**). |
| RG-POST-10 | Une publication ayant d'autres participants que son auteur ne peut plus être modifiée (**409**). |
| RG-POST-11 | Si une action change de niveau, de durée ou de catégorie, les points de l'auteur sont recalculés (§6.3) puis le badge. |
| RG-POST-12 | Les tags envoyés remplacent les tags existants (ajout des nouveaux, retrait des absents). |

#### F-POST-05 — Supprimer une publication

`DELETE /api/posts/{id}` — Auteur uniquement (**403**). Supprime aussi les likes, commentaires,
participations et associations de tags. Les points déjà gagnés ne sont pas retirés.

#### F-POST-06 — Publications par tag

`GET /api/posts-by-tag/{tag}` — Publications portant exactement ce tag. **404** si le tag n'existe pas.

### 5.4 PART — Participation aux défis

| ID | Fonctionnalité | Endpoint | Règles |
| --- | --- | --- | --- |
| F-PART-01 | Lister les participants | `GET /api/posts/{postId}/participants` | Renvoie les participations avec les utilisateurs. |
| F-PART-02 | Rejoindre un défi | `POST /api/posts/{postId}/participants` | Publication existante (404). Impossible de participer deux fois (**400**). La participation est créée « non terminée ». Une ligne de points à 0 est créée pour la catégorie si besoin. |
| F-PART-03 | Modifier sa participation | `PATCH /api/posts/{postId}/participants` | Modifie `is_completed` de sa propre participation. **N'attribue pas de points.** |
| F-PART-04 | Terminer un défi | `PATCH /api/posts/{postId}/participants/completed` | Passe la participation à « terminée », attribue les points du défi au participant (§6) et recalcule son badge. |
| F-PART-05 | Quitter un défi | `DELETE /api/posts/{postId}/participants/{userId}` | Supprime la participation. |

### 5.5 SOC — Likes et commentaires

| ID | Fonctionnalité | Endpoint | Règles |
| --- | --- | --- | --- |
| F-SOC-01 | Liker | `POST /api/posts/{postId}/likes` | Un seul like par utilisateur et par publication (**400 Post already liked**). Notifie l'auteur s'il n'est pas l'auteur du like. |
| F-SOC-02 | Retirer son like | `DELETE /api/posts/{postId}/likes` | **400 Post not liked** si aucun like. |
| F-SOC-03 | Commenter | `POST /api/posts/{postId}/comments` | `content` obligatoire. Notifie tous les participants de la publication, sauf l'auteur du commentaire. |
| F-SOC-04 | Modifier un commentaire | `PATCH /api/posts/comments/{id}` | `content` obligatoire. Auteur du commentaire uniquement (**403** sinon). |
| F-SOC-05 | Supprimer un commentaire | `DELETE /api/posts/comments/{id}` | Auteur du commentaire uniquement (**403** sinon). |

### 5.6 REL — Relations entre utilisateurs

Une relation relie un **follower** (celui qui suit) à un **following** (celui qui est suivi),
avec un statut :

```
  Compte public : (aucune) ── subscribe ──▶ approved

  Compte privé :
              subscribe                  accept
  (aucune) ────────────▶ pending ───────────────▶ approved
                           │  ▲                      │
          decline / cancel │  │                      │ unsubscribe / remove-follower
                           ▼  │                      ▼
                        (supprimée)             (supprimée)

  block : toute relation A→B passe à « blocked », la relation B→A est supprimée
  unblock : la relation « blocked » est supprimée
  Il existe au plus une relation A→B (contrainte de la base).
```

| ID | Fonctionnalité | Endpoint | Acteur | Règles |
| --- | --- | --- | --- | --- |
| F-REL-01 | Suivre | `POST /api/users/{userId}/subscribe` | Futur abonné | Impossible de se suivre soi-même (400), si une demande est déjà en attente ou approuvée (400), ou si l'on a bloqué l'utilisateur (400 : le débloquer d'abord). Statut `approved` pour un compte public, `pending` pour un compte privé (RG-REL-01). L'utilisateur suivi est notifié. |
| F-REL-02 | Accepter une demande | `POST /api/users/{userId}/accept-subscription-request` | Utilisateur suivi | La demande `pending` passe à `approved`. Notification. |
| F-REL-03 | Refuser une demande | `DELETE /api/users/{userId}/decline-subscription-request` | Utilisateur suivi | La demande est supprimée. |
| F-REL-04 | Annuler sa demande | `DELETE /api/users/{userId}/cancel-subscription-request` | Demandeur | La demande `pending` est supprimée. |
| F-REL-05 | Se désabonner | `DELETE /api/users/{userId}/unsubscribe` | Abonné | Supprime l'abonnement approuvé (404 sinon). |
| F-REL-06 | Retirer un abonné | `DELETE /api/remove-follower/{userId}` | Utilisateur suivi | Supprime l'abonnement approuvé de cet abonné. |
| F-REL-07 | Bloquer | `POST /api/users/{userId}/block` | Utilisateur | Voir schéma. Applique RG-T-04. |
| F-REL-08 | Débloquer | `DELETE /api/users/{userId}/unblock` | Utilisateur | Supprime le blocage. L'ancien abonnement n'est pas restauré. |

| RG | Règle |
| --- | --- |
| RG-REL-01 | Suivre un compte **public** abonne immédiatement (`approved`). Suivre un compte **privé** crée une demande `pending`, que l'utilisateur accepte ou refuse. Un changement de confidentialité ne modifie pas les relations existantes. |

### 5.7 SRCH — Recherche

`GET /api/search/{q}`

| RG | Règle |
| --- | --- |
| RG-SRCH-01 | Recherche d'utilisateurs : pseudo ou e-mail contenant `q` (insensible à la casse), 10 résultats max, avec leur badge. |
| RG-SRCH-02 | Recherche de publications : titre ou description contenant `q` (10 max), complétée par les publications des 5 premiers tags contenant `q` (voir **E-19** : les tags ne sont pas pris en compte). |
| RG-SRCH-03 | Les publications non visibles (RG-T-03, RG-T-04) sont exclues. |

### 5.8 REF — Référentiels

#### Catégories

`GET /api/categories`, `GET /api/categories/{id}` — Lecture seule. Valeurs initiales :

| Catégories |
| --- |
| Mobilité · Alimentation · Déchets · Biodiversité · Energie · Do It Yourself · Technologies · Seconde vie · Divers |

#### Tags

| Endpoint | Fonctionnalité |
| --- | --- |
| `GET /api/tags` | Liste de tous les tags |
| `POST /api/tags` | Création d'un tag (`tag`) |

Un tag ne peut pas être supprimé : il est partagé entre les publications de tous les utilisateurs.
Son libellé est unique : créer un tag existant renvoie celui-ci, et un libellé envoyé deux fois avec
une publication n'est rattaché qu'une fois.

Les tags sont surtout créés automatiquement lors de la création d'une publication (RG-POST-08).

### 5.9 MOD — Signalement

`POST /api/submit-report`

| | |
| --- | --- |
| Entrées | `ID` (publication signalée), `title`, `authorID`, `result` (motif), `content` (optionnel) |
| Effet | Un e-mail est envoyé à l'adresse de modération `report@ecogest.dev`. Aucune donnée n'est enregistrée. |
| Sortie | `{ message: "Formulaire soumis avec succès" }` |

Le traitement du signalement (suppression, etc.) se fait hors de l'API.

### 5.10 MEDIA — Images

| ID | Endpoint | Règles |
| --- | --- | --- |
| F-MEDIA-01 | `POST /api/users/{userId}/uploadImage` | Photo de profil. Formats jpg, jpeg, png, gif ; 2 Mo max (SVG refusé depuis Laravel 12). Remplace et supprime l'ancienne image. |
| F-MEDIA-02 | `POST /api/posts/{postId}/uploadImage` | Image d'une publication. Mêmes règles. |
| F-MEDIA-03 | `GET /api/image/{path}` | Lecture d'une image. **Public** : ni clé API ni jeton requis, pour être affichée directement par les clients. |

Seul le propriétaire peut modifier l'image : l'utilisateur lui-même ou l'auteur de la publication (**403** sinon).
La lecture est limitée aux images publiques (chemins `public/…`) : tout autre chemin, ou un fichier absent, répond **404**.

### 5.11 WEB — Pages légales

| URL | Contenu |
| --- | --- |
| `GET /` | Règlement de l'application |
| `GET /cgu` | Conditions générales d'utilisation |

Pages HTML publiques, requises notamment pour la publication sur les stores.

---

## 6. Système de gamification

### 6.1 Calcul des points d'une publication

```
points = valeur du niveau × nombre de jours
```

| Niveau | Valeur |
| --- | --- |
| `easy` | 10 |
| `medium` | 20 |
| `hard` | 30 |

| Type | Nombre de jours |
| --- | --- |
| Action | 1 |
| Défi | `end_date − start_date + 1` (jours inclus) |

*Exemple* : un défi « medium » du 1er au 7 du mois rapporte 20 × 7 = **140 points**.

### 6.2 Points par catégorie et trophées

Pour chaque couple (utilisateur, catégorie), deux compteurs :

| Compteur | Rôle |
| --- | --- |
| `total_point` | Cumul de tous les points gagnés dans la catégorie. Ne baisse pas lors des trophées. |
| `current_point` | Points vers le prochain trophée de la catégorie. |

| RG | Règle |
| --- | --- |
| RG-GAME-01 | Les points gagnés sont ajoutés aux deux compteurs de la catégorie de la publication. |
| RG-GAME-02 | Tant que `current_point` ≥ **250**, un **trophée** est attribué dans cette catégorie et 250 points sont retirés de `current_point`. Plusieurs trophées peuvent être gagnés en une fois. |
| RG-GAME-03 | Les points sont attribués à la création d'une action (RG-POST-06) et à la fin d'un défi (F-PART-04). |

### 6.3 Recalcul lors d'une modification d'action

| Cas | Effet |
| --- | --- |
| Même catégorie, niveau ou durée modifiés | `current_point` est ajusté de la différence de points. |
| Catégorie modifiée | Les points sont retirés de `current_point` de l'ancienne catégorie et ajoutés à la nouvelle (avec trophées éventuels). |

### 6.4 Badges

Le badge reflète le **total de points toutes catégories** (somme des `total_point`).
Il est recalculé après chaque gain de points : l'utilisateur reçoit le badge de plus haut seuil atteint.

| Badge | Seuil (points) |
| --- | --- |
| Jeune Pousse | 0 |
| Bourgeon Actif | 250 |
| Tige Engagée | 1 000 |
| Arbre Protecteur | 5 000 |
| Forêt Exemplaire | 15 000 |

### 6.5 Consultation

| Endpoint | Contenu | Accès |
| --- | --- | --- |
| `GET /api/users/{userId}/categories-points` | Points par catégorie | RG-T-03 (**400 User private** sinon) |
| `GET /api/users/{userId}/trophies` | Trophées avec leur catégorie | RG-T-03 |
| `GET /api/users/{userId}/trophies/{categoryId}` | Trophée d'une catégorie | RG-T-03 |

---

## 7. Notifications

### 7.1 Événements

| Événement | Destinataire | Titre |
| --- | --- | --- |
| Like d'une publication | Auteur de la publication (sauf like de soi-même) | « {pseudo} a liké votre publication ! » |
| Commentaire | Tous les participants de la publication, sauf l'auteur du commentaire | « {pseudo} a commenté votre publication ! » |
| Demande d'abonnement (compte privé) | Utilisateur suivi | « {pseudo} a demandé à vous suivre ! » |
| Nouvel abonné (compte public) | Utilisateur suivi | « {pseudo} vous suit maintenant ! » |
| Demande acceptée | Utilisateur qui a fait la demande | « {pseudo} a accepté votre demande d'invitation ! » |

### 7.2 Canaux

| Canal | Usage |
| --- | --- |
| Base de données | Historique consultable via `GET /api/me/notifications` |
| Pusher Channels (broadcast) | Temps réel dans l'application ouverte, sur les canaux privés `like.user.{id}`, `comment.user.{id}`, `subscription.user.{id}` (seul l'utilisateur `{id}` peut les écouter) |
| Pusher Beams | Notification push mobile (APNs / FCM) |

Sans configuration Pusher, les notifications sont seulement enregistrées en base.

### 7.3 Liste des notifications

`GET /api/me/notifications` renvoie, pour chaque notification : le titre, l'utilisateur à
l'origine, la publication / le commentaire / l'abonnement concerné et la notification brute
(dont `read_at`). Une notification dont l'objet a été supprimé est renvoyée vide.

---

## 8. Modèle de données

### 8.1 Entités

| Entité (table) | Description | Attributs principaux |
| --- | --- | --- |
| Utilisateur (`users`) | Compte | `username` (unique), `email` (unique), `password`, `image`, `birthdate`, `biography`, `position`, `is_private`, `badge_id` |
| Récompense (`rewards`) | Badge ou trophée | `title`, `image`, `type` (`badge`/`trophy`), `point` (seuil) |
| Catégorie (`categories`) | Thème écologique | `title`, `image` |
| Publication (`posts`) | Action ou défi | `category_id`, `author_id`, `title`, `description`, `image`, `position`, `type`, `level`, `start_date`, `end_date` |
| Participation (`user_post_participation`) | Lien utilisateur ↔ publication | `post_id`, `participant_id`, `is_completed` |
| Points par catégorie (`user_point_category`) | Compteurs | `user_id`, `category_id`, `current_point`, `total_point` |
| Trophée obtenu (`user_trophy`) | Un trophée gagné | `user_id`, `category_id` |
| Relation (`users_relation`) | Abonnement / blocage | `follower_id`, `following_id`, `status` (`pending`/`approved`/`denied`/`blocked`) |
| Commentaire (`comments`) | | `post_id`, `author_id`, `content` |
| Like (`likes`) | | `post_id`, `user_id` |
| Tag (`tags`) | Mot-clé | `label` |
| Tag de publication (`tag_post`) | Lien tag ↔ publication | `tag_id`, `post_id` |
| Notification (`notifications`) | Notification Laravel | `type`, `notifiable`, `data`, `read_at` |
| Jeton de réinitialisation (`password_reset_tokens`) | | `email`, `token` |
| Jeton d'accès (`personal_access_tokens`) | Sanctum | `token`, `last_used_at`… |

### 8.2 Relations

```
Récompense(badge) 1 ──── n Utilisateur
Catégorie         1 ──── n Publication
Utilisateur       1 ──── n Publication            (auteur, nullable)
Utilisateur       n ──── n Publication            via Participation
Utilisateur       n ──── n Publication            via Like
Utilisateur       1 ──── n Commentaire n ──── 1 Publication
Publication       n ──── n Tag                    via tag_post
Utilisateur       n ──── n Catégorie              via Points par catégorie / Trophée obtenu
Utilisateur       n ──── n Utilisateur            via Relation (follower → following)
```

### 8.3 Règles de suppression

| Suppression de… | Effet |
| --- | --- |
| Utilisateur | Publications et commentaires conservés sans auteur (sauf les actions, supprimées par RG-USER-03) ; participations, likes, points, trophées, relations supprimés. |
| Publication | Participations, likes, commentaires, tags associés supprimés. |
| Catégorie | Points et trophées de la catégorie supprimés. |
| Tag | Associations supprimées. |

---

## 9. Exigences non fonctionnelles

| ID | Exigence |
| --- | --- |
| ENF-01 | **Sécurité** : HTTPS en production (reverse proxy Nginx + Certbot), clé API applicative comparée à temps constant, jetons Sanctum, mots de passe et jetons de réinitialisation hachés, limitation de débit (60 requêtes/min par utilisateur, 600 images/min par adresse IP, 10/min par adresse IP sur connexion, inscription et mot de passe oublié). |
| ENF-02 | **Confidentialité** : respect des comptes privés et des blocages sur toutes les lectures (RG-T-03, RG-T-04). |
| ENF-03 | **Performance** : fil paginé (8 publications par page), recherche limitée à 10 résultats par type. |
| ENF-04 | **Disponibilité** : déploiement Docker sur VPS avec redémarrage automatique des conteneurs. |
| ENF-05 | **Images** : 2 Mo max, formats jpg / jpeg / png / gif. Le SVG est refusé (règle `image` de Laravel 12+, le SVG pouvant contenir du script). |
| ENF-06 | **Documentation** : documentation interactive des endpoints générée par Scribe. |
| ENF-07 | **Tests** : tests unitaires et de fonctionnalité PHPUnit (`composer test`), couverture ≥ 85 % (quality gate). |
| ENF-08 | **Langue** : messages d'erreur de l'API en anglais, notifications et mails en français. |

---

## 10. Écarts et anomalies constatés

Écarts entre le comportement attendu décrit ci-dessus et le code actuel. À traiter en priorité
selon la criticité. Les écarts de sécurité ont été corrigés lors de la refonte n-tiers ; les autres
écarts fonctionnels sont conservés à l'identique et restent à traiter.

| ID | Criticité | Fonctionnalité | Constat |
| --- | --- | --- | --- |
| **E-01** | ✅ Corrigé | F-AUTH-05 | **Corrigé** : jeton vérifié, haché, à usage unique, valable 60 min. *Constat initial :* le jeton de réinitialisation est lu mais **jamais vérifié** : connaître l'e-mail d'un utilisateur suffit à changer son mot de passe. Le jeton n'est pas non plus supprimé après usage ni limité dans le temps. |
| **E-02** | ✅ Corrigé | F-SOC-04, F-SOC-05 | **Corrigé** : réservé à l'auteur (403). *Constat initial :* aucun contrôle d'auteur : tout utilisateur connecté peut modifier ou supprimer n'importe quel commentaire. |
| **E-03** | ✅ Corrigé | F-MEDIA-01, F-MEDIA-02 | **Corrigé** : réservé au propriétaire (403) ; le champ `image` de la modification d'une publication est ignoré. *Constat initial :* aucun contrôle de propriétaire : tout utilisateur peut remplacer la photo de profil d'un autre ou l'image d'une publication qui ne lui appartient pas. |
| **E-04** | ✅ Corrigé | F-MEDIA-03 | **Corrigé** : lecture limitée au dossier `public/`, 404 sinon. *Constat initial :* `GET /api/image/{path}` ne restreint pas le chemin : risque de lecture de fichiers hors du dossier des images (`../`). |
| **E-05** | 🟠 Majeur | F-USER-05 | `challenges/abandoned` renvoie **toujours une liste vide** (les défis trouvés ne sont pas ajoutés au résultat). `challenges/in-progress` inclut aussi les défis futurs ou dont la date est passée. |
| **E-06** | ✅ Corrigé | F-REL-02 | **Corrigé** : envoyée au demandeur, avec le nom de l'utilisateur qui accepte. *Constat initial :* La notification « demande acceptée » est envoyée à l'utilisateur **qui accepte**, au lieu du demandeur. |
| **E-07** | 🟠 Majeur | F-PART-05, F-PART-03 | Le contrôle d'accès pour quitter un défi est mal branché (il porte sur un identifiant et non sur un utilisateur). Un participant peut aussi passer sa participation à « terminée » via F-PART-03 sans gagner de points, puis appeler F-PART-04 plusieurs fois et **gagner les points en double**. |
| **E-08** | ✅ Corrigé | Trophées, points | **Corrigé** : routes d'écriture supprimées, points et trophées en lecture seule (405 sur les autres méthodes). *Constat initial :* `POST /api/users/{id}/trophies`, `PATCH`, `DELETE` et `POST /api/users/{id}/categories-points` sont exposés sans contrôle : un utilisateur peut s'attribuer des trophées ou en supprimer. Ces données devraient être calculées uniquement par le serveur. |
| **E-09** | ✅ Corrigé | F-USER-02 | **Corrigé** : `badge_id` ignoré. *Constat initial :* `badge_id` est modifiable par l'utilisateur, alors qu'il doit être calculé (§6.4). |
| **E-10** | ✅ Corrigé | Tags | **Corrigé** : route de suppression supprimée (405), création et lecture d'un tag par libellé fonctionnelles. *Constat initial :* tout utilisateur peut supprimer n'importe quel tag. `GET /api/tags/{tag}` ne renvoie rien. `POST /api/tags` provoque une erreur (service non injecté). |
| **E-11** | 🟡 Mineur | F-POST-05 | Supprimer une publication ne retire pas les points gagnés. |
| **E-12** | 🟡 Mineur | F-AUTH-03, F-AUTH-05 | Les erreurs sont renvoyées avec un code HTTP 200 (statut dans le corps), contrairement au reste de l'API. |
| **E-13** | 🟡 Mineur | F-POST-04 | À la modification, une valeur `type` quelconque déclenche le contrôle des dates de défi. Les valeurs `type` et `level` ne sont pas validées contre les valeurs autorisées (création et modification). |
| **E-14** | 🟡 Mineur | Mails | Les variables `MAIL_*` ne sont pas fournies par le pipeline de production : les e-mails (mot de passe oublié, signalement) ne partent pas en production. |
| **E-15** | ⚪ Info | Code | Le statut de relation `denied` n'est jamais utilisé. (L'import d'un `PushNotificationController` inexistant a été retiré.) |
| **E-16** | ✅ Corrigé | F-POST-06 | **Corrigé** : publications visibles portant le tag, 404 « Tag not found. » si le tag n'existe pas. *Constat initial :* `GET /api/posts-by-tag/{tag}` répond toujours **500** : le modèle `Tag` n'a pas de relation `posts` (seulement `tag_post`). |
| **E-17** | 🟠 Majeur | F-PART-04 | En terminant un défi, les points sont attribués à l'**auteur** du défi et non au participant (`UserPointService::updateUserCurrentPointCategory` utilise `author_id`). Le badge recalculé est celui du participant. |
| **E-18** | ✅ Corrigé | F-MEDIA-01, F-MEDIA-02 | **Corrigé** : le contrat n'annonce plus le SVG. *Constat initial :* Le contrat d'API annonce encore le format SVG pour l'envoi d'images, refusé depuis Laravel 12 (annotation de `ImageController` à corriger avec E-03). |
| **E-19** | 🟡 Mineur | F-SRCH (RG-SRCH-02) | La recherche de publications ne prend pas en compte les tags : les publications des tags correspondants ne sont pas ajoutées au résultat. |

---

## 11. Glossaire

| Terme | Définition |
| --- | --- |
| **Action / geste** | Publication d'un geste écologique ponctuel déjà réalisé. Rapporte des points immédiatement. |
| **Défi / challenge** | Publication d'un engagement sur une période, que d'autres peuvent rejoindre. |
| **Participation** | Inscription d'un utilisateur à une publication ; terminée ou non. |
| **Catégorie** | Domaine écologique d'une publication (Mobilité, Alimentation…). |
| **Tag** | Mot-clé libre associé à une publication. |
| **Points courants** | Points d'une catégorie restant avant le prochain trophée. |
| **Points totaux** | Cumul de tous les points gagnés dans une catégorie. |
| **Trophée** | Récompense obtenue tous les 250 points dans une catégorie. |
| **Badge** | Niveau global de l'utilisateur, selon son total de points. |
| **Compte privé** | Compte dont le contenu n'est visible que par les abonnés approuvés. |
| **Follower / abonné** | Utilisateur qui en suit un autre. |
| **Following / abonnement** | Utilisateur suivi. |
| **Clé API** | Clé secrète partagée entre l'API et ses clients officiels (header `X-API-KEY`). |
| **Jeton (token) Bearer** | Jeton d'authentification renvoyé à la connexion (Laravel Sanctum). |
