<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta content="IE=edge,chrome=1" http-equiv="X-UA-Compatible">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title>EcoGest API</title>

    <link href="https://fonts.googleapis.com/css?family=Open+Sans&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.style.css") }}" media="screen">
    <link rel="stylesheet" href="{{ asset("/vendor/scribe/css/theme-default.print.css") }}" media="print">

    <script src="https://cdn.jsdelivr.net/npm/lodash@4.17.10/lodash.min.js"></script>

    <link rel="stylesheet"
          href="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/styles/obsidian.min.css">
    <script src="https://unpkg.com/@highlightjs/cdn-assets@11.6.0/highlight.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jets/0.14.1/jets.min.js"></script>

    <style id="language-style">
        /* starts out as display none and is replaced with js later  */
                    body .content .bash-example code { display: none; }
                    body .content .javascript-example code { display: none; }
                    body .content .php-example code { display: none; }
            </style>

    <script>
        var tryItOutBaseUrl = "http://localhost";
        var useCsrf = Boolean();
        var csrfUrl = "/sanctum/csrf-cookie";
    </script>
    <script src="{{ asset("/vendor/scribe/js/tryitout-5.11.0.js") }}"></script>

    <script src="{{ asset("/vendor/scribe/js/theme-default-5.11.0.js") }}"></script>

</head>

<body data-languages="[&quot;bash&quot;,&quot;javascript&quot;,&quot;php&quot;]">

<a href="#" id="nav-button">
    <span>
        MENU
        <img src="{{ asset("/vendor/scribe/images/navbar.png") }}" alt="navbar-image"/>
    </span>
</a>
<div class="tocify-wrapper">
    
            <div class="lang-selector">
                                            <button type="button" class="lang-button" data-language-name="bash">bash</button>
                                            <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
                                            <button type="button" class="lang-button" data-language-name="php">php</button>
                    </div>
    
    <div class="search">
        <input type="text" class="search" id="input-search" placeholder="Search">
    </div>

    <div id="toc">
                    <ul id="tocify-header-introduction" class="tocify-header">
                <li class="tocify-item level-1" data-unique="introduction">
                    <a href="#introduction">Introduction</a>
                </li>
                            </ul>
                    <ul id="tocify-header-authenticating-requests" class="tocify-header">
                <li class="tocify-item level-1" data-unique="authenticating-requests">
                    <a href="#authenticating-requests">Authenticating requests</a>
                </li>
                            </ul>
                    <ul id="tocify-header-authentification" class="tocify-header">
                <li class="tocify-item level-1" data-unique="authentification">
                    <a href="#authentification">Authentification</a>
                </li>
                                    <ul id="tocify-subheader-authentification" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="authentification-POSTapi-login">
                                <a href="#authentification-POSTapi-login">Connexion</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="authentification-POSTapi-register">
                                <a href="#authentification-POSTapi-register">Inscription</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="authentification-POSTapi-request-reset-password">
                                <a href="#authentification-POSTapi-request-reset-password">Mot de passe oublié : demande</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="authentification-POSTapi-reset-password">
                                <a href="#authentification-POSTapi-reset-password">Mot de passe oublié : réinitialisation</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="authentification-POSTapi-change-password">
                                <a href="#authentification-POSTapi-change-password">Changer son mot de passe</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-profil" class="tocify-header">
                <li class="tocify-item level-1" data-unique="profil">
                    <a href="#profil">Profil</a>
                </li>
                                    <ul id="tocify-subheader-profil" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="profil-GETapi-me">
                                <a href="#profil-GETapi-me">Mon profil</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="profil-PATCHapi-me">
                                <a href="#profil-PATCHapi-me">Modifier mon profil</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="profil-DELETEapi-me">
                                <a href="#profil-DELETEapi-me">Supprimer mon compte</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-utilisateurs" class="tocify-header">
                <li class="tocify-item level-1" data-unique="utilisateurs">
                    <a href="#utilisateurs">Utilisateurs</a>
                </li>
                                    <ul id="tocify-subheader-utilisateurs" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="utilisateurs-GETapi-users--userId-">
                                <a href="#utilisateurs-GETapi-users--userId-">Profil d'un utilisateur</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="utilisateurs-GETapi-users--userId--actions">
                                <a href="#utilisateurs-GETapi-users--userId--actions">Actions d'un utilisateur</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="utilisateurs-GETapi-users--userId--challenges-completed">
                                <a href="#utilisateurs-GETapi-users--userId--challenges-completed">Défis terminés d'un utilisateur</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="utilisateurs-GETapi-users--userId--challenges-in-progress">
                                <a href="#utilisateurs-GETapi-users--userId--challenges-in-progress">Défis en cours d'un utilisateur</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="utilisateurs-GETapi-users--userId--challenges-abandoned">
                                <a href="#utilisateurs-GETapi-users--userId--challenges-abandoned">Défis abandonnés d'un utilisateur</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="utilisateurs-GETapi-users--userId--challenges-next">
                                <a href="#utilisateurs-GETapi-users--userId--challenges-next">Défis à venir d'un utilisateur</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="utilisateurs-GETapi-users--userId--posts">
                                <a href="#utilisateurs-GETapi-users--userId--posts">Participations d'un utilisateur</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-publications" class="tocify-header">
                <li class="tocify-item level-1" data-unique="publications">
                    <a href="#publications">Publications</a>
                </li>
                                    <ul id="tocify-subheader-publications" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="publications-GETapi-posts-by-tag--tag-">
                                <a href="#publications-GETapi-posts-by-tag--tag-">Publications par tag</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="publications-GETapi-posts">
                                <a href="#publications-GETapi-posts">Fil d'actualité</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="publications-POSTapi-posts">
                                <a href="#publications-POSTapi-posts">Créer une publication</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="publications-GETapi-posts--id-">
                                <a href="#publications-GETapi-posts--id-">Détail d'une publication</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="publications-PUTapi-posts--id-">
                                <a href="#publications-PUTapi-posts--id-">Modifier une publication</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="publications-DELETEapi-posts--id-">
                                <a href="#publications-DELETEapi-posts--id-">Supprimer une publication</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-participations" class="tocify-header">
                <li class="tocify-item level-1" data-unique="participations">
                    <a href="#participations">Participations</a>
                </li>
                                    <ul id="tocify-subheader-participations" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="participations-GETapi-posts--postId--participants">
                                <a href="#participations-GETapi-posts--postId--participants">Participants d'une publication</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="participations-POSTapi-posts--postId--participants">
                                <a href="#participations-POSTapi-posts--postId--participants">Rejoindre un défi</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="participations-PATCHapi-posts--postId--participants">
                                <a href="#participations-PATCHapi-posts--postId--participants">Modifier ma participation</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="participations-DELETEapi-posts--postId--participants--userId-">
                                <a href="#participations-DELETEapi-posts--postId--participants--userId-">Quitter un défi</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="participations-PATCHapi-posts--postId--participants-completed">
                                <a href="#participations-PATCHapi-posts--postId--participants-completed">Terminer un défi</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-likes" class="tocify-header">
                <li class="tocify-item level-1" data-unique="likes">
                    <a href="#likes">Likes</a>
                </li>
                                    <ul id="tocify-subheader-likes" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="likes-POSTapi-posts--postId--likes">
                                <a href="#likes-POSTapi-posts--postId--likes">Liker une publication</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="likes-DELETEapi-posts--postId--likes">
                                <a href="#likes-DELETEapi-posts--postId--likes">Retirer son like</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-commentaires" class="tocify-header">
                <li class="tocify-item level-1" data-unique="commentaires">
                    <a href="#commentaires">Commentaires</a>
                </li>
                                    <ul id="tocify-subheader-commentaires" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="commentaires-POSTapi-posts--postId--comments">
                                <a href="#commentaires-POSTapi-posts--postId--comments">Commenter une publication</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="commentaires-PATCHapi-posts-comments--id-">
                                <a href="#commentaires-PATCHapi-posts-comments--id-">Modifier un commentaire</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="commentaires-DELETEapi-posts-comments--id-">
                                <a href="#commentaires-DELETEapi-posts-comments--id-">Supprimer un commentaire</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-abonnements-et-blocage" class="tocify-header">
                <li class="tocify-item level-1" data-unique="abonnements-et-blocage">
                    <a href="#abonnements-et-blocage">Abonnements et blocage</a>
                </li>
                                    <ul id="tocify-subheader-abonnements-et-blocage" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="abonnements-et-blocage-POSTapi-users--userId--subscribe">
                                <a href="#abonnements-et-blocage-POSTapi-users--userId--subscribe">Suivre</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="abonnements-et-blocage-DELETEapi-users--userId--unsubscribe">
                                <a href="#abonnements-et-blocage-DELETEapi-users--userId--unsubscribe">Se désabonner</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="abonnements-et-blocage-POSTapi-users--userId--accept-subscription-request">
                                <a href="#abonnements-et-blocage-POSTapi-users--userId--accept-subscription-request">Accepter une demande</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="abonnements-et-blocage-DELETEapi-users--userId--decline-subscription-request">
                                <a href="#abonnements-et-blocage-DELETEapi-users--userId--decline-subscription-request">Refuser une demande</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="abonnements-et-blocage-DELETEapi-users--userId--cancel-subscription-request">
                                <a href="#abonnements-et-blocage-DELETEapi-users--userId--cancel-subscription-request">Annuler ma demande</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="abonnements-et-blocage-POSTapi-users--userId--block">
                                <a href="#abonnements-et-blocage-POSTapi-users--userId--block">Bloquer un utilisateur</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="abonnements-et-blocage-DELETEapi-users--userId--unblock">
                                <a href="#abonnements-et-blocage-DELETEapi-users--userId--unblock">Débloquer un utilisateur</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="abonnements-et-blocage-DELETEapi-remove-follower--userId-">
                                <a href="#abonnements-et-blocage-DELETEapi-remove-follower--userId-">Retirer un abonné</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-recherche" class="tocify-header">
                <li class="tocify-item level-1" data-unique="recherche">
                    <a href="#recherche">Recherche</a>
                </li>
                                    <ul id="tocify-subheader-recherche" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="recherche-GETapi-search--q-">
                                <a href="#recherche-GETapi-search--q-">Rechercher</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-gamification" class="tocify-header">
                <li class="tocify-item level-1" data-unique="gamification">
                    <a href="#gamification">Gamification</a>
                </li>
                                    <ul id="tocify-subheader-gamification" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="gamification-GETapi-users--userId--categories-points">
                                <a href="#gamification-GETapi-users--userId--categories-points">Points par catégorie</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="gamification-GETapi-users--userId--categories-points--id-">
                                <a href="#gamification-GETapi-users--userId--categories-points--id-">Points dans une catégorie</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="gamification-GETapi-users--userId--trophies">
                                <a href="#gamification-GETapi-users--userId--trophies">Trophées d'un utilisateur</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="gamification-GETapi-users--userId--trophies--id-">
                                <a href="#gamification-GETapi-users--userId--trophies--id-">Trophée d'une catégorie</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-categories" class="tocify-header">
                <li class="tocify-item level-1" data-unique="categories">
                    <a href="#categories">Catégories</a>
                </li>
                                    <ul id="tocify-subheader-categories" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="categories-GETapi-categories">
                                <a href="#categories-GETapi-categories">Liste des catégories</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="categories-GETapi-categories--id-">
                                <a href="#categories-GETapi-categories--id-">Détail d'une catégorie</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-tags" class="tocify-header">
                <li class="tocify-item level-1" data-unique="tags">
                    <a href="#tags">Tags</a>
                </li>
                                    <ul id="tocify-subheader-tags" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="tags-GETapi-tags">
                                <a href="#tags-GETapi-tags">Liste des tags</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="tags-POSTapi-tags">
                                <a href="#tags-POSTapi-tags">Créer un tag</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-notifications" class="tocify-header">
                <li class="tocify-item level-1" data-unique="notifications">
                    <a href="#notifications">Notifications</a>
                </li>
                                    <ul id="tocify-subheader-notifications" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="notifications-GETapi-me-notifications">
                                <a href="#notifications-GETapi-me-notifications">Mes notifications</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-signalement" class="tocify-header">
                <li class="tocify-item level-1" data-unique="signalement">
                    <a href="#signalement">Signalement</a>
                </li>
                                    <ul id="tocify-subheader-signalement" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="signalement-POSTapi-submit-report">
                                <a href="#signalement-POSTapi-submit-report">Signaler une publication</a>
                            </li>
                                                                        </ul>
                            </ul>
                    <ul id="tocify-header-images" class="tocify-header">
                <li class="tocify-item level-1" data-unique="images">
                    <a href="#images">Images</a>
                </li>
                                    <ul id="tocify-subheader-images" class="tocify-subheader">
                                                    <li class="tocify-item level-2" data-unique="images-GETapi-image--path-">
                                <a href="#images-GETapi-image--path-">Lire une image</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="images-POSTapi-users--userId--uploadImage">
                                <a href="#images-POSTapi-users--userId--uploadImage">Photo de profil</a>
                            </li>
                                                                                <li class="tocify-item level-2" data-unique="images-POSTapi-posts--postId--uploadImage">
                                <a href="#images-POSTapi-posts--postId--uploadImage">Image d'une publication</a>
                            </li>
                                                                        </ul>
                            </ul>
            </div>

    <ul class="toc-footer" id="toc-footer">
                    <li style="padding-bottom: 5px;"><a href="{{ route("scribe.postman") }}">View Postman collection</a></li>
                            <li style="padding-bottom: 5px;"><a href="{{ route("scribe.openapi") }}">View OpenAPI spec</a></li>
                <li><a href="http://github.com/knuckleswtf/scribe">Documentation powered by Scribe ✍</a></li>
    </ul>

    <ul class="toc-footer" id="last-updated">
        <li>Last updated: December 29, 2026</li>
    </ul>
</div>

<div class="page-wrapper">
    <div class="dark-box"></div>
    <div class="content">
        <h1 id="introduction">Introduction</h1>
<p>API REST du réseau social EcoGest : gestes et défis écologiques, communauté, gamification.</p>
<aside>
    <strong>Base URL</strong>: <code>http://localhost</code>
</aside>
<pre><code>Cette documentation est le **contrat d'interface** de l'API EcoGest : pour chaque route, les données attendues en entrée et renvoyées en sortie.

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

Les règles métier sont décrites dans les [spécifications fonctionnelles](https://github.com/AugustinSeguin/ecogest-api/blob/develop/docs/functionnal-spec/spec.md).</code></pre>

        <h1 id="authenticating-requests">Authenticating requests</h1>
<p>To authenticate requests, include an <strong><code>Authorization</code></strong> header with the value <strong><code>"Bearer {ACCESS_TOKEN}"</code></strong>.</p>
<p>All authenticated endpoints are marked with a <code>requires authentication</code> badge in the documentation below.</p>
<p>Récupérez un jeton avec <code>POST /api/login</code> ou <code>POST /api/register</code> (champ <code>access_token</code>), puis envoyez-le dans le header <code>Authorization: Bearer {ACCESS_TOKEN}</code>.</p>

        <h1 id="authentification">Authentification</h1>

    

                                <h2 id="authentification-POSTapi-login">Connexion</h2>

<p>
</p>

<p>Échange l'e-mail et le mot de passe contre un jeton d'accès Bearer.</p>

<span id="example-requests-POSTapi-login">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/login" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}" \
    --data "{
    \"email\": \"camille_verte@example.com\",
    \"password\": \"Ecogest!2026\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/login"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};

let body = {
    "email": "camille_verte@example.com",
    "password": "Ecogest!2026"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/login';
$response = $client-&gt;post(
    $url,
    [
        'headers' =&gt; [
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
        'json' =&gt; [
            'email' =&gt; 'camille_verte@example.com',
            'password' =&gt; 'Ecogest!2026',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-POSTapi-login">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;access_token&quot;: &quot;7|bA9kQ2xYp4LmN8vR3tW6zC1dF5gH0jKs&quot;,
    &quot;token_type&quot;: &quot;Bearer&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (400, Identifiants invalides):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Login information is invalid.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-login" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-login"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-login"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-login" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-login">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-login" data-method="POST"
      data-path="api/login"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-login', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-login"
                    onclick="tryItOut('POSTapi-login');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-login"
                    onclick="cancelTryOut('POSTapi-login');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-login"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/login</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-login"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-login"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="POSTapi-login"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="POSTapi-login"
               value="camille_verte@example.com"
               data-component="body">
    <br>
<p>Adresse e-mail du compte. Example: <code>camille_verte@example.com</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="password"                data-endpoint="POSTapi-login"
               value="Ecogest!2026"
               data-component="body">
    <br>
<p>Mot de passe. Example: <code>Ecogest!2026</code></p>
        </div>
        </form>

    <h3>Response</h3>
    <h4 class="fancy-heading-panel"><b>Response Fields</b></h4>
    <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>access_token</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
<br>
<p>Jeton à envoyer dans le header <code>Authorization: Bearer {access_token}</code>.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>token_type</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
<br>
<p>Toujours <code>Bearer</code>.</p>
        </div>
                        <h2 id="authentification-POSTapi-register">Inscription</h2>

<p>
</p>

<p>Crée un compte public avec le badge de départ et renvoie directement un jeton d'accès.</p>

<span id="example-requests-POSTapi-register">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/register" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}" \
    --data "{
    \"email\": \"camille_verte@example.com\",
    \"username\": \"camille_verte\",
    \"password\": \"Ecogest!2026\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/register"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};

let body = {
    "email": "camille_verte@example.com",
    "username": "camille_verte",
    "password": "Ecogest!2026"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/register';
$response = $client-&gt;post(
    $url,
    [
        'headers' =&gt; [
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
        'json' =&gt; [
            'email' =&gt; 'camille_verte@example.com',
            'username' =&gt; 'camille_verte',
            'password' =&gt; 'Ecogest!2026',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-POSTapi-register">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;access_token&quot;: &quot;7|bA9kQ2xYp4LmN8vR3tW6zC1dF5gH0jKs&quot;,
    &quot;token_type&quot;: &quot;Bearer&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (400, E-mail invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Email format is invalid.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (400, Pseudo invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Username format is invalid (it musts contain between 5 &amp; 29 characters).&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (400, Mot de passe trop faible):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Password format is invalid.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (409, E-mail déjà utilisé):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Email already used.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (409, Pseudo déjà utilisé):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Username already used.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-register" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-register"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-register"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-register" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-register">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-register" data-method="POST"
      data-path="api/register"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-register', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-register"
                    onclick="tryItOut('POSTapi-register');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-register"
                    onclick="cancelTryOut('POSTapi-register');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-register"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/register</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-register"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-register"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="POSTapi-register"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="POSTapi-register"
               value="camille_verte@example.com"
               data-component="body">
    <br>
<p>Adresse e-mail valide et unique. Example: <code>camille_verte@example.com</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>username</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="username"                data-endpoint="POSTapi-register"
               value="camille_verte"
               data-component="body">
    <br>
<p>Pseudo unique, entre 5 et 29 caractères. Example: <code>camille_verte</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="password"                data-endpoint="POSTapi-register"
               value="Ecogest!2026"
               data-component="body">
    <br>
<p>Au moins 8 caractères dont une minuscule, une majuscule, un chiffre et un caractère spécial. Example: <code>Ecogest!2026</code></p>
        </div>
        </form>

    <h3>Response</h3>
    <h4 class="fancy-heading-panel"><b>Response Fields</b></h4>
    <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>access_token</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
<br>
<p>Jeton à envoyer dans le header <code>Authorization: Bearer {access_token}</code>.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>token_type</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
<br>
<p>Toujours <code>Bearer</code>.</p>
        </div>
                        <h2 id="authentification-POSTapi-request-reset-password">Mot de passe oublié : demande</h2>

<p>
</p>

<p>Envoie un e-mail contenant un lien de réinitialisation avec un jeton à usage unique.</p>

<span id="example-requests-POSTapi-request-reset-password">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/request-reset-password" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}" \
    --data "{
    \"email\": \"camille_verte@example.com\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/request-reset-password"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};

let body = {
    "email": "camille_verte@example.com"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/request-reset-password';
$response = $client-&gt;post(
    $url,
    [
        'headers' =&gt; [
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
        'json' =&gt; [
            'email' =&gt; 'camille_verte@example.com',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-POSTapi-request-reset-password">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Email sent to reset password&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Compte introuvable):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Not Found&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Données invalides):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;The content field is required.&quot;,
    &quot;errors&quot;: {
        &quot;content&quot;: [
            &quot;The content field is required.&quot;
        ]
    }
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-request-reset-password" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-request-reset-password"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-request-reset-password"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-request-reset-password" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-request-reset-password">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-request-reset-password" data-method="POST"
      data-path="api/request-reset-password"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-request-reset-password', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-request-reset-password"
                    onclick="tryItOut('POSTapi-request-reset-password');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-request-reset-password"
                    onclick="cancelTryOut('POSTapi-request-reset-password');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-request-reset-password"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/request-reset-password</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-request-reset-password"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-request-reset-password"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="POSTapi-request-reset-password"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="POSTapi-request-reset-password"
               value="camille_verte@example.com"
               data-component="body">
    <br>
<p>E-mail du compte. Example: <code>camille_verte@example.com</code></p>
        </div>
        </form>

                    <h2 id="authentification-POSTapi-reset-password">Mot de passe oublié : réinitialisation</h2>

<p>
</p>

<p>Définit un nouveau mot de passe à partir du jeton reçu par e-mail.</p>
<p>Le jeton est à usage unique et expire au bout de 60 minutes. <strong>Attention</strong> : le code HTTP est toujours 200, le résultat est dans le champ <code>status</code> (écart E-12).</p>

<span id="example-requests-POSTapi-reset-password">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/reset-password" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}" \
    --data "{
    \"token\": \"Zx8Lq0...\",
    \"email\": \"camille_verte@example.com\",
    \"password\": \"Ecogest!2027\",
    \"confirm_password\": \"Ecogest!2027\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/reset-password"
);

const headers = {
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};

let body = {
    "token": "Zx8Lq0...",
    "email": "camille_verte@example.com",
    "password": "Ecogest!2027",
    "confirm_password": "Ecogest!2027"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/reset-password';
$response = $client-&gt;post(
    $url,
    [
        'headers' =&gt; [
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
        'json' =&gt; [
            'token' =&gt; 'Zx8Lq0...',
            'email' =&gt; 'camille_verte@example.com',
            'password' =&gt; 'Ecogest!2027',
            'confirm_password' =&gt; 'Ecogest!2027',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-POSTapi-reset-password">
            <blockquote>
            <p>Example response (200, Jeton invalide ou expiré):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;status&quot;: 400,
    &quot;message&quot;: &quot;This password reset token is invalid.&quot;,
    &quot;data&quot;: []
}</code>
 </pre>
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;status&quot;: 200,
    &quot;message&quot;: &quot;Password updated successfully.&quot;,
    &quot;data&quot;: []
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Compte introuvable):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Not Found&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-reset-password" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-reset-password"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-reset-password"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-reset-password" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-reset-password">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-reset-password" data-method="POST"
      data-path="api/reset-password"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-reset-password', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-reset-password"
                    onclick="tryItOut('POSTapi-reset-password');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-reset-password"
                    onclick="cancelTryOut('POSTapi-reset-password');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-reset-password"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/reset-password</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-reset-password"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-reset-password"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="POSTapi-reset-password"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>token</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="token"                data-endpoint="POSTapi-reset-password"
               value="Zx8Lq0..."
               data-component="body">
    <br>
<p>Jeton reçu par e-mail (64 caractères). Example: <code>Zx8Lq0...</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="POSTapi-reset-password"
               value="camille_verte@example.com"
               data-component="body">
    <br>
<p>E-mail du compte. Example: <code>camille_verte@example.com</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="password"                data-endpoint="POSTapi-reset-password"
               value="Ecogest!2027"
               data-component="body">
    <br>
<p>Nouveau mot de passe (même règle qu'à l'inscription). Example: <code>Ecogest!2027</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>confirm_password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="confirm_password"                data-endpoint="POSTapi-reset-password"
               value="Ecogest!2027"
               data-component="body">
    <br>
<p>Identique à <code>password</code>. Example: <code>Ecogest!2027</code></p>
        </div>
        </form>

                    <h2 id="authentification-POSTapi-change-password">Changer son mot de passe</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p><strong>Attention</strong> : le code HTTP est toujours 200, le résultat est dans le champ <code>status</code> du corps (écart E-12).</p>

<span id="example-requests-POSTapi-change-password">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/change-password" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}" \
    --data "{
    \"old_password\": \"Ecogest!2026\",
    \"new_password\": \"Ecogest!2027\",
    \"confirm_password\": \"Ecogest!2027\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/change-password"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};

let body = {
    "old_password": "Ecogest!2026",
    "new_password": "Ecogest!2027",
    "confirm_password": "Ecogest!2027"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/change-password';
$response = $client-&gt;post(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
        'json' =&gt; [
            'old_password' =&gt; 'Ecogest!2026',
            'new_password' =&gt; 'Ecogest!2027',
            'confirm_password' =&gt; 'Ecogest!2027',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-POSTapi-change-password">
            <blockquote>
            <p>Example response (200, Ancien mot de passe incorrect):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;status&quot;: 400,
    &quot;message&quot;: &quot;Check your old password.&quot;,
    &quot;data&quot;: []
}</code>
 </pre>
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;status&quot;: 200,
    &quot;message&quot;: &quot;Password updated successfully.&quot;,
    &quot;data&quot;: []
}</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-change-password" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-change-password"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-change-password"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-change-password" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-change-password">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-change-password" data-method="POST"
      data-path="api/change-password"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-change-password', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-change-password"
                    onclick="tryItOut('POSTapi-change-password');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-change-password"
                    onclick="cancelTryOut('POSTapi-change-password');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-change-password"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/change-password</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-change-password"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-change-password"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-change-password"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="POSTapi-change-password"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>old_password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="old_password"                data-endpoint="POSTapi-change-password"
               value="Ecogest!2026"
               data-component="body">
    <br>
<p>Mot de passe actuel. Example: <code>Ecogest!2026</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>new_password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="new_password"                data-endpoint="POSTapi-change-password"
               value="Ecogest!2027"
               data-component="body">
    <br>
<p>Nouveau mot de passe, différent de l'actuel, même règle qu'à l'inscription. Example: <code>Ecogest!2027</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>confirm_password</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="confirm_password"                data-endpoint="POSTapi-change-password"
               value="Ecogest!2027"
               data-component="body">
    <br>
<p>Identique à <code>new_password</code>. Example: <code>Ecogest!2027</code></p>
        </div>
        </form>

    <h3>Response</h3>
    <h4 class="fancy-heading-panel"><b>Response Fields</b></h4>
    <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>status</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
<br>
<p>200 en cas de succès, 400 sinon.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>message</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
<br>
<p>Message de résultat.</p>
        </div>
                    <h1 id="profil">Profil</h1>

    

                                <h2 id="profil-GETapi-me">Mon profil</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Profil complet de l'utilisateur connecté : badge, trophées, participations, abonnés, abonnements et total de points.</p>

<span id="example-requests-GETapi-me">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/me" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/me"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/me';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-GETapi-me">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;id&quot;: 12,
    &quot;username&quot;: &quot;camille_verte&quot;,
    &quot;email&quot;: &quot;camille_verte@example.com&quot;,
    &quot;image&quot;: &quot;public/users/camille_verte.jpg&quot;,
    &quot;birthdate&quot;: &quot;1995-04-18&quot;,
    &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
    &quot;position&quot;: &quot;Lyon&quot;,
    &quot;is_private&quot;: false,
    &quot;badge_id&quot;: 2,
    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
    &quot;badge&quot;: {
        &quot;id&quot;: 2,
        &quot;title&quot;: &quot;Bourgeon Actif&quot;,
        &quot;image&quot;: null,
        &quot;type&quot;: &quot;badge&quot;,
        &quot;point&quot;: 250,
        &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
    },
    &quot;user_trophy&quot;: [
        {
            &quot;id&quot;: 3,
            &quot;user_id&quot;: 12,
            &quot;category_id&quot;: 1,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
        }
    ],
    &quot;user_post_participation&quot;: [
        {
            &quot;id&quot;: 310,
            &quot;participant_id&quot;: 12,
            &quot;post_id&quot;: 105,
            &quot;is_completed&quot;: false,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
        }
    ],
    &quot;follower&quot;: [
        {
            &quot;id&quot;: 61,
            &quot;follower_id&quot;: 27,
            &quot;following_id&quot;: 12,
            &quot;status&quot;: &quot;approved&quot;,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;follower&quot;: {
                &quot;id&quot;: 27,
                &quot;username&quot;: &quot;leo_velo&quot;,
                &quot;email&quot;: &quot;leo_velo@example.com&quot;,
                &quot;image&quot;: &quot;public/users/leo_velo.jpg&quot;,
                &quot;birthdate&quot;: &quot;1995-04-18&quot;,
                &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
                &quot;position&quot;: &quot;Lyon&quot;,
                &quot;is_private&quot;: false,
                &quot;badge_id&quot;: 2,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
            }
        }
    ],
    &quot;following&quot;: [
        {
            &quot;id&quot;: 62,
            &quot;follower_id&quot;: 12,
            &quot;following_id&quot;: 27,
            &quot;status&quot;: &quot;approved&quot;,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;following&quot;: {
                &quot;id&quot;: 27,
                &quot;username&quot;: &quot;leo_velo&quot;,
                &quot;email&quot;: &quot;leo_velo@example.com&quot;,
                &quot;image&quot;: &quot;public/users/leo_velo.jpg&quot;,
                &quot;birthdate&quot;: &quot;1995-04-18&quot;,
                &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
                &quot;position&quot;: &quot;Lyon&quot;,
                &quot;is_private&quot;: false,
                &quot;badge_id&quot;: 2,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
            }
        }
    ],
    &quot;total_point&quot;: 420
}</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-me" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-me"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-me"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-me" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-me">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-me" data-method="GET"
      data-path="api/me"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-me', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-me"
                    onclick="tryItOut('GETapi-me');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-me"
                    onclick="cancelTryOut('GETapi-me');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-me"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/me</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-me"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-me"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-me"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="GETapi-me"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        </form>

    <h3>Response</h3>
    <h4 class="fancy-heading-panel"><b>Response Fields</b></h4>
    <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>total_point</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
<br>
<p>Somme des points gagnés dans toutes les catégories.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>follower</code></b>&nbsp;&nbsp;
<small>object[]</small>&nbsp;
 &nbsp;
 &nbsp;
<br>
<p>Abonnements dont je suis la cible (mes abonnés), avec l'utilisateur <code>follower</code>.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>following</code></b>&nbsp;&nbsp;
<small>object[]</small>&nbsp;
 &nbsp;
 &nbsp;
<br>
<p>Mes abonnements, avec l'utilisateur <code>following</code>.</p>
        </div>
                        <h2 id="profil-PATCHapi-me">Modifier mon profil</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Tous les champs sont optionnels ; seuls les champs envoyés sont modifiés.</p>

<span id="example-requests-PATCHapi-me">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PATCH \
    "http://localhost/api/me" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}" \
    --data "{
    \"email\": \"camille@example.com\",
    \"username\": \"camille_verte\",
    \"badge_id\": 2,
    \"birthdate\": \"1995-04-18\",
    \"biography\": \"Zéro déchet depuis 2020.\",
    \"position\": \"Lyon\",
    \"is_private\": false
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/me"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};

let body = {
    "email": "camille@example.com",
    "username": "camille_verte",
    "badge_id": 2,
    "birthdate": "1995-04-18",
    "biography": "Zéro déchet depuis 2020.",
    "position": "Lyon",
    "is_private": false
};

fetch(url, {
    method: "PATCH",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/me';
$response = $client-&gt;patch(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
        'json' =&gt; [
            'email' =&gt; 'camille@example.com',
            'username' =&gt; 'camille_verte',
            'badge_id' =&gt; 2,
            'birthdate' =&gt; '1995-04-18',
            'biography' =&gt; 'Zéro déchet depuis 2020.',
            'position' =&gt; 'Lyon',
            'is_private' =&gt; false,
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-PATCHapi-me">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;id&quot;: 12,
    &quot;username&quot;: &quot;camille_verte&quot;,
    &quot;email&quot;: &quot;camille_verte@example.com&quot;,
    &quot;image&quot;: &quot;public/users/camille_verte.jpg&quot;,
    &quot;birthdate&quot;: &quot;1995-04-18&quot;,
    &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
    &quot;position&quot;: &quot;Lyon&quot;,
    &quot;is_private&quot;: false,
    &quot;badge_id&quot;: 2,
    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Données invalides):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;The content field is required.&quot;,
    &quot;errors&quot;: {
        &quot;content&quot;: [
            &quot;The content field is required.&quot;
        ]
    }
}</code>
 </pre>
    </span>
<span id="execution-results-PATCHapi-me" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PATCHapi-me"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PATCHapi-me"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PATCHapi-me" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PATCHapi-me">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PATCHapi-me" data-method="PATCH"
      data-path="api/me"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PATCHapi-me', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PATCHapi-me"
                    onclick="tryItOut('PATCHapi-me');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PATCHapi-me"
                    onclick="cancelTryOut('PATCHapi-me');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PATCHapi-me"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/me</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PATCHapi-me"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PATCHapi-me"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PATCHapi-me"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="PATCHapi-me"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>email</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="email"                data-endpoint="PATCHapi-me"
               value="camille@example.com"
               data-component="body">
    <br>
<p>E-mail. Example: <code>camille@example.com</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>username</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="username"                data-endpoint="PATCHapi-me"
               value="camille_verte"
               data-component="body">
    <br>
<p>Pseudo (255 caractères max). Example: <code>camille_verte</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>badge_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="badge_id"                data-endpoint="PATCHapi-me"
               value="2"
               data-component="body">
    <br>
<p>Ignoré : le badge est calculé par le serveur (écart E-09). Example: <code>2</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>birthdate</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="birthdate"                data-endpoint="PATCHapi-me"
               value="1995-04-18"
               data-component="body">
    <br>
<p>Date de naissance (YYYY-MM-DD). Example: <code>1995-04-18</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>biography</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="biography"                data-endpoint="PATCHapi-me"
               value="Zéro déchet depuis 2020."
               data-component="body">
    <br>
<p>Biographie. Example: <code>Zéro déchet depuis 2020.</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>position</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="position"                data-endpoint="PATCHapi-me"
               value="Lyon"
               data-component="body">
    <br>
<p>Localisation (255 caractères max). Example: <code>Lyon</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_private</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PATCHapi-me" style="display: none">
            <input type="radio" name="is_private"
                   value="true"
                   data-endpoint="PATCHapi-me"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PATCHapi-me" style="display: none">
            <input type="radio" name="is_private"
                   value="false"
                   data-endpoint="PATCHapi-me"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p><code>true</code> pour un compte privé : le contenu n'est visible que par les abonnés approuvés. Example: <code>false</code></p>
        </div>
        </form>

                    <h2 id="profil-DELETEapi-me">Supprimer mon compte</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Supprime le compte et ses actions. Les défis créés et les commentaires sont conservés sans auteur.</p>

<span id="example-requests-DELETEapi-me">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost/api/me" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/me"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/me';
$response = $client-&gt;delete(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-DELETEapi-me">
            <blockquote>
            <p>Example response (200, Succès (corps vide)):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{}</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-me" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-me"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-me"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-me" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-me">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-me" data-method="DELETE"
      data-path="api/me"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-me', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-me"
                    onclick="tryItOut('DELETEapi-me');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-me"
                    onclick="cancelTryOut('DELETEapi-me');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-me"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/me</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="DELETEapi-me"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-me"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-me"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="DELETEapi-me"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        </form>

                <h1 id="utilisateurs">Utilisateurs</h1>

    

                                <h2 id="utilisateurs-GETapi-users--userId-">Profil d&#039;un utilisateur</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Pseudo, badge et total de points sont toujours renvoyés. Trophées, participations, abonnés et abonnements sont des listes vides si le compte est privé et non suivi, ou en cas de blocage.</p>

<span id="example-requests-GETapi-users--userId-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/users/12" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/users/12"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/users/12';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-GETapi-users--userId-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;id&quot;: 12,
    &quot;username&quot;: &quot;camille_verte&quot;,
    &quot;email&quot;: &quot;camille_verte@example.com&quot;,
    &quot;image&quot;: &quot;public/users/camille_verte.jpg&quot;,
    &quot;birthdate&quot;: &quot;1995-04-18&quot;,
    &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
    &quot;position&quot;: &quot;Lyon&quot;,
    &quot;is_private&quot;: false,
    &quot;badge_id&quot;: 2,
    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
    &quot;badge&quot;: {
        &quot;id&quot;: 2,
        &quot;title&quot;: &quot;Bourgeon Actif&quot;,
        &quot;image&quot;: null,
        &quot;type&quot;: &quot;badge&quot;,
        &quot;point&quot;: 250,
        &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
    },
    &quot;user_trophy&quot;: [
        {
            &quot;id&quot;: 3,
            &quot;user_id&quot;: 12,
            &quot;category_id&quot;: 1,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
        }
    ],
    &quot;user_post_participation&quot;: [
        {
            &quot;id&quot;: 310,
            &quot;participant_id&quot;: 12,
            &quot;post_id&quot;: 105,
            &quot;is_completed&quot;: false,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
        }
    ],
    &quot;follower&quot;: [
        {
            &quot;id&quot;: 61,
            &quot;follower_id&quot;: 27,
            &quot;following_id&quot;: 12,
            &quot;status&quot;: &quot;approved&quot;,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;follower&quot;: {
                &quot;id&quot;: 27,
                &quot;username&quot;: &quot;leo_velo&quot;,
                &quot;email&quot;: &quot;leo_velo@example.com&quot;,
                &quot;image&quot;: &quot;public/users/leo_velo.jpg&quot;,
                &quot;birthdate&quot;: &quot;1995-04-18&quot;,
                &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
                &quot;position&quot;: &quot;Lyon&quot;,
                &quot;is_private&quot;: false,
                &quot;badge_id&quot;: 2,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
            }
        }
    ],
    &quot;following&quot;: [
        {
            &quot;id&quot;: 62,
            &quot;follower_id&quot;: 12,
            &quot;following_id&quot;: 27,
            &quot;status&quot;: &quot;approved&quot;,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;following&quot;: {
                &quot;id&quot;: 27,
                &quot;username&quot;: &quot;leo_velo&quot;,
                &quot;email&quot;: &quot;leo_velo@example.com&quot;,
                &quot;image&quot;: &quot;public/users/leo_velo.jpg&quot;,
                &quot;birthdate&quot;: &quot;1995-04-18&quot;,
                &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
                &quot;position&quot;: &quot;Lyon&quot;,
                &quot;is_private&quot;: false,
                &quot;badge_id&quot;: 2,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
            }
        }
    ],
    &quot;total_point&quot;: 420
}</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Utilisateur introuvable):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Not Found&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-users--userId-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-users--userId-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-users--userId-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-users--userId-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-users--userId-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-users--userId-" data-method="GET"
      data-path="api/users/{userId}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-users--userId-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-users--userId-"
                    onclick="tryItOut('GETapi-users--userId-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-users--userId-"
                    onclick="cancelTryOut('GETapi-users--userId-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-users--userId-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/users/{userId}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-users--userId-"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-users--userId-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-users--userId-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="GETapi-users--userId-"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>userId</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="userId"                data-endpoint="GETapi-users--userId-"
               value="12"
               data-component="url">
    <br>
<p>Identifiant de l'utilisateur. Example: <code>12</code></p>
            </div>
                    </form>

                    <h2 id="utilisateurs-GETapi-users--userId--actions">Actions d&#039;un utilisateur</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Actions (gestes) réalisées par l'utilisateur.</p>

<span id="example-requests-GETapi-users--userId--actions">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/users/12/actions" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/users/12/actions"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/users/12/actions';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-GETapi-users--userId--actions">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">[
    {
        &quot;id&quot;: 105,
        &quot;category_id&quot;: 1,
        &quot;author_id&quot;: 12,
        &quot;title&quot;: &quot;Une semaine sans voiture&quot;,
        &quot;description&quot;: &quot;Je vais au travail &agrave; v&eacute;lo toute la semaine.&quot;,
        &quot;image&quot;: &quot;public/posts/105.jpg&quot;,
        &quot;position&quot;: &quot;Lyon&quot;,
        &quot;type&quot;: &quot;challenge&quot;,
        &quot;level&quot;: &quot;medium&quot;,
        &quot;start_date&quot;: &quot;2026-11-03&quot;,
        &quot;end_date&quot;: &quot;2026-11-09&quot;,
        &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
        &quot;user_post_participation&quot;: [
            {
                &quot;id&quot;: 310,
                &quot;participant_id&quot;: 12,
                &quot;post_id&quot;: 105,
                &quot;is_completed&quot;: false,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;users&quot;: {
                    &quot;id&quot;: 12,
                    &quot;username&quot;: &quot;camille_verte&quot;,
                    &quot;email&quot;: &quot;camille_verte@example.com&quot;,
                    &quot;image&quot;: &quot;public/users/camille_verte.jpg&quot;,
                    &quot;birthdate&quot;: &quot;1995-04-18&quot;,
                    &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
                    &quot;position&quot;: &quot;Lyon&quot;,
                    &quot;is_private&quot;: false,
                    &quot;badge_id&quot;: 2,
                    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
                }
            },
            {
                &quot;id&quot;: 311,
                &quot;participant_id&quot;: 27,
                &quot;post_id&quot;: 105,
                &quot;is_completed&quot;: false,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;users&quot;: {
                    &quot;id&quot;: 27,
                    &quot;username&quot;: &quot;leo_velo&quot;,
                    &quot;email&quot;: &quot;leo_velo@example.com&quot;,
                    &quot;image&quot;: &quot;public/users/leo_velo.jpg&quot;,
                    &quot;birthdate&quot;: &quot;1995-04-18&quot;,
                    &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
                    &quot;position&quot;: &quot;Lyon&quot;,
                    &quot;is_private&quot;: false,
                    &quot;badge_id&quot;: 2,
                    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
                }
            }
        ],
        &quot;category&quot;: {
            &quot;id&quot;: 1,
            &quot;title&quot;: &quot;Mobilit&eacute;&quot;,
            &quot;image&quot;: null,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
        },
        &quot;tags&quot;: [
            {
                &quot;id&quot;: 4,
                &quot;label&quot;: &quot;velo&quot;
            },
            {
                &quot;id&quot;: 9,
                &quot;label&quot;: &quot;mobilite-douce&quot;
            }
        ],
        &quot;like&quot;: [
            {
                &quot;id&quot;: 540,
                &quot;post_id&quot;: 105,
                &quot;user_id&quot;: 27,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
            }
        ],
        &quot;comment&quot;: [
            {
                &quot;id&quot;: 88,
                &quot;post_id&quot;: 105,
                &quot;author_id&quot;: 27,
                &quot;content&quot;: &quot;Je te rejoins !&quot;,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;users&quot;: {
                    &quot;id&quot;: 27,
                    &quot;username&quot;: &quot;leo_velo&quot;,
                    &quot;email&quot;: &quot;leo_velo@example.com&quot;,
                    &quot;image&quot;: &quot;public/users/leo_velo.jpg&quot;,
                    &quot;birthdate&quot;: &quot;1995-04-18&quot;,
                    &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
                    &quot;position&quot;: &quot;Lyon&quot;,
                    &quot;is_private&quot;: false,
                    &quot;badge_id&quot;: 2,
                    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
                }
            }
        ],
        &quot;user&quot;: {
            &quot;id&quot;: 12,
            &quot;username&quot;: &quot;camille_verte&quot;,
            &quot;email&quot;: &quot;camille_verte@example.com&quot;,
            &quot;image&quot;: &quot;public/users/camille_verte.jpg&quot;,
            &quot;birthdate&quot;: &quot;1995-04-18&quot;,
            &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
            &quot;position&quot;: &quot;Lyon&quot;,
            &quot;is_private&quot;: false,
            &quot;badge_id&quot;: 2,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;badge&quot;: {
                &quot;id&quot;: 2,
                &quot;title&quot;: &quot;Bourgeon Actif&quot;,
                &quot;image&quot;: null,
                &quot;type&quot;: &quot;badge&quot;,
                &quot;point&quot;: 250,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
            }
        }
    }
]</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Compte privé non suivi ou utilisateur bloqué):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;This action is unauthorized.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Utilisateur introuvable):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Not Found&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-users--userId--actions" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-users--userId--actions"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-users--userId--actions"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-users--userId--actions" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-users--userId--actions">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-users--userId--actions" data-method="GET"
      data-path="api/users/{userId}/actions"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-users--userId--actions', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-users--userId--actions"
                    onclick="tryItOut('GETapi-users--userId--actions');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-users--userId--actions"
                    onclick="cancelTryOut('GETapi-users--userId--actions');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-users--userId--actions"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/users/{userId}/actions</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-users--userId--actions"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-users--userId--actions"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-users--userId--actions"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="GETapi-users--userId--actions"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>userId</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="userId"                data-endpoint="GETapi-users--userId--actions"
               value="12"
               data-component="url">
    <br>
<p>Identifiant de l'utilisateur. Example: <code>12</code></p>
            </div>
                    </form>

                    <h2 id="utilisateurs-GETapi-users--userId--challenges-completed">Défis terminés d&#039;un utilisateur</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Défis auxquels l'utilisateur a participé et qu'il a terminés.</p>

<span id="example-requests-GETapi-users--userId--challenges-completed">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/users/12/challenges/completed" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/users/12/challenges/completed"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/users/12/challenges/completed';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-GETapi-users--userId--challenges-completed">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">[
    {
        &quot;id&quot;: 105,
        &quot;category_id&quot;: 1,
        &quot;author_id&quot;: 12,
        &quot;title&quot;: &quot;Une semaine sans voiture&quot;,
        &quot;description&quot;: &quot;Je vais au travail &agrave; v&eacute;lo toute la semaine.&quot;,
        &quot;image&quot;: &quot;public/posts/105.jpg&quot;,
        &quot;position&quot;: &quot;Lyon&quot;,
        &quot;type&quot;: &quot;challenge&quot;,
        &quot;level&quot;: &quot;medium&quot;,
        &quot;start_date&quot;: &quot;2026-11-03&quot;,
        &quot;end_date&quot;: &quot;2026-11-09&quot;,
        &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
        &quot;user_post_participation&quot;: [
            {
                &quot;id&quot;: 310,
                &quot;participant_id&quot;: 12,
                &quot;post_id&quot;: 105,
                &quot;is_completed&quot;: false,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;users&quot;: {
                    &quot;id&quot;: 12,
                    &quot;username&quot;: &quot;camille_verte&quot;,
                    &quot;email&quot;: &quot;camille_verte@example.com&quot;,
                    &quot;image&quot;: &quot;public/users/camille_verte.jpg&quot;,
                    &quot;birthdate&quot;: &quot;1995-04-18&quot;,
                    &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
                    &quot;position&quot;: &quot;Lyon&quot;,
                    &quot;is_private&quot;: false,
                    &quot;badge_id&quot;: 2,
                    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
                }
            },
            {
                &quot;id&quot;: 311,
                &quot;participant_id&quot;: 27,
                &quot;post_id&quot;: 105,
                &quot;is_completed&quot;: false,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;users&quot;: {
                    &quot;id&quot;: 27,
                    &quot;username&quot;: &quot;leo_velo&quot;,
                    &quot;email&quot;: &quot;leo_velo@example.com&quot;,
                    &quot;image&quot;: &quot;public/users/leo_velo.jpg&quot;,
                    &quot;birthdate&quot;: &quot;1995-04-18&quot;,
                    &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
                    &quot;position&quot;: &quot;Lyon&quot;,
                    &quot;is_private&quot;: false,
                    &quot;badge_id&quot;: 2,
                    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
                }
            }
        ],
        &quot;category&quot;: {
            &quot;id&quot;: 1,
            &quot;title&quot;: &quot;Mobilit&eacute;&quot;,
            &quot;image&quot;: null,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
        },
        &quot;tags&quot;: [
            {
                &quot;id&quot;: 4,
                &quot;label&quot;: &quot;velo&quot;
            },
            {
                &quot;id&quot;: 9,
                &quot;label&quot;: &quot;mobilite-douce&quot;
            }
        ],
        &quot;like&quot;: [
            {
                &quot;id&quot;: 540,
                &quot;post_id&quot;: 105,
                &quot;user_id&quot;: 27,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
            }
        ],
        &quot;comment&quot;: [
            {
                &quot;id&quot;: 88,
                &quot;post_id&quot;: 105,
                &quot;author_id&quot;: 27,
                &quot;content&quot;: &quot;Je te rejoins !&quot;,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;users&quot;: {
                    &quot;id&quot;: 27,
                    &quot;username&quot;: &quot;leo_velo&quot;,
                    &quot;email&quot;: &quot;leo_velo@example.com&quot;,
                    &quot;image&quot;: &quot;public/users/leo_velo.jpg&quot;,
                    &quot;birthdate&quot;: &quot;1995-04-18&quot;,
                    &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
                    &quot;position&quot;: &quot;Lyon&quot;,
                    &quot;is_private&quot;: false,
                    &quot;badge_id&quot;: 2,
                    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
                }
            }
        ],
        &quot;user&quot;: {
            &quot;id&quot;: 12,
            &quot;username&quot;: &quot;camille_verte&quot;,
            &quot;email&quot;: &quot;camille_verte@example.com&quot;,
            &quot;image&quot;: &quot;public/users/camille_verte.jpg&quot;,
            &quot;birthdate&quot;: &quot;1995-04-18&quot;,
            &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
            &quot;position&quot;: &quot;Lyon&quot;,
            &quot;is_private&quot;: false,
            &quot;badge_id&quot;: 2,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;badge&quot;: {
                &quot;id&quot;: 2,
                &quot;title&quot;: &quot;Bourgeon Actif&quot;,
                &quot;image&quot;: null,
                &quot;type&quot;: &quot;badge&quot;,
                &quot;point&quot;: 250,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
            }
        }
    }
]</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Compte privé non suivi ou utilisateur bloqué):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;This action is unauthorized.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Utilisateur introuvable):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Not Found&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-users--userId--challenges-completed" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-users--userId--challenges-completed"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-users--userId--challenges-completed"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-users--userId--challenges-completed" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-users--userId--challenges-completed">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-users--userId--challenges-completed" data-method="GET"
      data-path="api/users/{userId}/challenges/completed"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-users--userId--challenges-completed', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-users--userId--challenges-completed"
                    onclick="tryItOut('GETapi-users--userId--challenges-completed');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-users--userId--challenges-completed"
                    onclick="cancelTryOut('GETapi-users--userId--challenges-completed');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-users--userId--challenges-completed"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/users/{userId}/challenges/completed</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-users--userId--challenges-completed"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-users--userId--challenges-completed"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-users--userId--challenges-completed"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="GETapi-users--userId--challenges-completed"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>userId</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="userId"                data-endpoint="GETapi-users--userId--challenges-completed"
               value="12"
               data-component="url">
    <br>
<p>Identifiant de l'utilisateur. Example: <code>12</code></p>
            </div>
                    </form>

                    <h2 id="utilisateurs-GETapi-users--userId--challenges-in-progress">Défis en cours d&#039;un utilisateur</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Défis non terminés. Écart E-05 : inclut aussi les défis futurs et expirés.</p>

<span id="example-requests-GETapi-users--userId--challenges-in-progress">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/users/12/challenges/in-progress" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/users/12/challenges/in-progress"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/users/12/challenges/in-progress';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-GETapi-users--userId--challenges-in-progress">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">[
    {
        &quot;id&quot;: 105,
        &quot;category_id&quot;: 1,
        &quot;author_id&quot;: 12,
        &quot;title&quot;: &quot;Une semaine sans voiture&quot;,
        &quot;description&quot;: &quot;Je vais au travail &agrave; v&eacute;lo toute la semaine.&quot;,
        &quot;image&quot;: &quot;public/posts/105.jpg&quot;,
        &quot;position&quot;: &quot;Lyon&quot;,
        &quot;type&quot;: &quot;challenge&quot;,
        &quot;level&quot;: &quot;medium&quot;,
        &quot;start_date&quot;: &quot;2026-11-03&quot;,
        &quot;end_date&quot;: &quot;2026-11-09&quot;,
        &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
        &quot;user_post_participation&quot;: [
            {
                &quot;id&quot;: 310,
                &quot;participant_id&quot;: 12,
                &quot;post_id&quot;: 105,
                &quot;is_completed&quot;: false,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;users&quot;: {
                    &quot;id&quot;: 12,
                    &quot;username&quot;: &quot;camille_verte&quot;,
                    &quot;email&quot;: &quot;camille_verte@example.com&quot;,
                    &quot;image&quot;: &quot;public/users/camille_verte.jpg&quot;,
                    &quot;birthdate&quot;: &quot;1995-04-18&quot;,
                    &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
                    &quot;position&quot;: &quot;Lyon&quot;,
                    &quot;is_private&quot;: false,
                    &quot;badge_id&quot;: 2,
                    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
                }
            },
            {
                &quot;id&quot;: 311,
                &quot;participant_id&quot;: 27,
                &quot;post_id&quot;: 105,
                &quot;is_completed&quot;: false,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;users&quot;: {
                    &quot;id&quot;: 27,
                    &quot;username&quot;: &quot;leo_velo&quot;,
                    &quot;email&quot;: &quot;leo_velo@example.com&quot;,
                    &quot;image&quot;: &quot;public/users/leo_velo.jpg&quot;,
                    &quot;birthdate&quot;: &quot;1995-04-18&quot;,
                    &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
                    &quot;position&quot;: &quot;Lyon&quot;,
                    &quot;is_private&quot;: false,
                    &quot;badge_id&quot;: 2,
                    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
                }
            }
        ],
        &quot;category&quot;: {
            &quot;id&quot;: 1,
            &quot;title&quot;: &quot;Mobilit&eacute;&quot;,
            &quot;image&quot;: null,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
        },
        &quot;tags&quot;: [
            {
                &quot;id&quot;: 4,
                &quot;label&quot;: &quot;velo&quot;
            },
            {
                &quot;id&quot;: 9,
                &quot;label&quot;: &quot;mobilite-douce&quot;
            }
        ],
        &quot;like&quot;: [
            {
                &quot;id&quot;: 540,
                &quot;post_id&quot;: 105,
                &quot;user_id&quot;: 27,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
            }
        ],
        &quot;comment&quot;: [
            {
                &quot;id&quot;: 88,
                &quot;post_id&quot;: 105,
                &quot;author_id&quot;: 27,
                &quot;content&quot;: &quot;Je te rejoins !&quot;,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;users&quot;: {
                    &quot;id&quot;: 27,
                    &quot;username&quot;: &quot;leo_velo&quot;,
                    &quot;email&quot;: &quot;leo_velo@example.com&quot;,
                    &quot;image&quot;: &quot;public/users/leo_velo.jpg&quot;,
                    &quot;birthdate&quot;: &quot;1995-04-18&quot;,
                    &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
                    &quot;position&quot;: &quot;Lyon&quot;,
                    &quot;is_private&quot;: false,
                    &quot;badge_id&quot;: 2,
                    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
                }
            }
        ],
        &quot;user&quot;: {
            &quot;id&quot;: 12,
            &quot;username&quot;: &quot;camille_verte&quot;,
            &quot;email&quot;: &quot;camille_verte@example.com&quot;,
            &quot;image&quot;: &quot;public/users/camille_verte.jpg&quot;,
            &quot;birthdate&quot;: &quot;1995-04-18&quot;,
            &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
            &quot;position&quot;: &quot;Lyon&quot;,
            &quot;is_private&quot;: false,
            &quot;badge_id&quot;: 2,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;badge&quot;: {
                &quot;id&quot;: 2,
                &quot;title&quot;: &quot;Bourgeon Actif&quot;,
                &quot;image&quot;: null,
                &quot;type&quot;: &quot;badge&quot;,
                &quot;point&quot;: 250,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
            }
        }
    }
]</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Compte privé non suivi ou utilisateur bloqué):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;This action is unauthorized.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Utilisateur introuvable):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Not Found&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-users--userId--challenges-in-progress" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-users--userId--challenges-in-progress"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-users--userId--challenges-in-progress"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-users--userId--challenges-in-progress" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-users--userId--challenges-in-progress">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-users--userId--challenges-in-progress" data-method="GET"
      data-path="api/users/{userId}/challenges/in-progress"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-users--userId--challenges-in-progress', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-users--userId--challenges-in-progress"
                    onclick="tryItOut('GETapi-users--userId--challenges-in-progress');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-users--userId--challenges-in-progress"
                    onclick="cancelTryOut('GETapi-users--userId--challenges-in-progress');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-users--userId--challenges-in-progress"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/users/{userId}/challenges/in-progress</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-users--userId--challenges-in-progress"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-users--userId--challenges-in-progress"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-users--userId--challenges-in-progress"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="GETapi-users--userId--challenges-in-progress"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>userId</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="userId"                data-endpoint="GETapi-users--userId--challenges-in-progress"
               value="12"
               data-component="url">
    <br>
<p>Identifiant de l'utilisateur. Example: <code>12</code></p>
            </div>
                    </form>

                    <h2 id="utilisateurs-GETapi-users--userId--challenges-abandoned">Défis abandonnés d&#039;un utilisateur</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Défis non terminés dont la date de fin est passée. <strong>⚠️ Écart E-05</strong> : renvoie actuellement toujours une liste vide.</p>

<span id="example-requests-GETapi-users--userId--challenges-abandoned">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/users/12/challenges/abandoned" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/users/12/challenges/abandoned"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/users/12/challenges/abandoned';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-GETapi-users--userId--challenges-abandoned">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">[
    {
        &quot;id&quot;: 105,
        &quot;category_id&quot;: 1,
        &quot;author_id&quot;: 12,
        &quot;title&quot;: &quot;Une semaine sans voiture&quot;,
        &quot;description&quot;: &quot;Je vais au travail &agrave; v&eacute;lo toute la semaine.&quot;,
        &quot;image&quot;: &quot;public/posts/105.jpg&quot;,
        &quot;position&quot;: &quot;Lyon&quot;,
        &quot;type&quot;: &quot;challenge&quot;,
        &quot;level&quot;: &quot;medium&quot;,
        &quot;start_date&quot;: &quot;2026-11-03&quot;,
        &quot;end_date&quot;: &quot;2026-11-09&quot;,
        &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
        &quot;user_post_participation&quot;: [
            {
                &quot;id&quot;: 310,
                &quot;participant_id&quot;: 12,
                &quot;post_id&quot;: 105,
                &quot;is_completed&quot;: false,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;users&quot;: {
                    &quot;id&quot;: 12,
                    &quot;username&quot;: &quot;camille_verte&quot;,
                    &quot;email&quot;: &quot;camille_verte@example.com&quot;,
                    &quot;image&quot;: &quot;public/users/camille_verte.jpg&quot;,
                    &quot;birthdate&quot;: &quot;1995-04-18&quot;,
                    &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
                    &quot;position&quot;: &quot;Lyon&quot;,
                    &quot;is_private&quot;: false,
                    &quot;badge_id&quot;: 2,
                    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
                }
            },
            {
                &quot;id&quot;: 311,
                &quot;participant_id&quot;: 27,
                &quot;post_id&quot;: 105,
                &quot;is_completed&quot;: false,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;users&quot;: {
                    &quot;id&quot;: 27,
                    &quot;username&quot;: &quot;leo_velo&quot;,
                    &quot;email&quot;: &quot;leo_velo@example.com&quot;,
                    &quot;image&quot;: &quot;public/users/leo_velo.jpg&quot;,
                    &quot;birthdate&quot;: &quot;1995-04-18&quot;,
                    &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
                    &quot;position&quot;: &quot;Lyon&quot;,
                    &quot;is_private&quot;: false,
                    &quot;badge_id&quot;: 2,
                    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
                }
            }
        ],
        &quot;category&quot;: {
            &quot;id&quot;: 1,
            &quot;title&quot;: &quot;Mobilit&eacute;&quot;,
            &quot;image&quot;: null,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
        },
        &quot;tags&quot;: [
            {
                &quot;id&quot;: 4,
                &quot;label&quot;: &quot;velo&quot;
            },
            {
                &quot;id&quot;: 9,
                &quot;label&quot;: &quot;mobilite-douce&quot;
            }
        ],
        &quot;like&quot;: [
            {
                &quot;id&quot;: 540,
                &quot;post_id&quot;: 105,
                &quot;user_id&quot;: 27,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
            }
        ],
        &quot;comment&quot;: [
            {
                &quot;id&quot;: 88,
                &quot;post_id&quot;: 105,
                &quot;author_id&quot;: 27,
                &quot;content&quot;: &quot;Je te rejoins !&quot;,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;users&quot;: {
                    &quot;id&quot;: 27,
                    &quot;username&quot;: &quot;leo_velo&quot;,
                    &quot;email&quot;: &quot;leo_velo@example.com&quot;,
                    &quot;image&quot;: &quot;public/users/leo_velo.jpg&quot;,
                    &quot;birthdate&quot;: &quot;1995-04-18&quot;,
                    &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
                    &quot;position&quot;: &quot;Lyon&quot;,
                    &quot;is_private&quot;: false,
                    &quot;badge_id&quot;: 2,
                    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
                }
            }
        ],
        &quot;user&quot;: {
            &quot;id&quot;: 12,
            &quot;username&quot;: &quot;camille_verte&quot;,
            &quot;email&quot;: &quot;camille_verte@example.com&quot;,
            &quot;image&quot;: &quot;public/users/camille_verte.jpg&quot;,
            &quot;birthdate&quot;: &quot;1995-04-18&quot;,
            &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
            &quot;position&quot;: &quot;Lyon&quot;,
            &quot;is_private&quot;: false,
            &quot;badge_id&quot;: 2,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;badge&quot;: {
                &quot;id&quot;: 2,
                &quot;title&quot;: &quot;Bourgeon Actif&quot;,
                &quot;image&quot;: null,
                &quot;type&quot;: &quot;badge&quot;,
                &quot;point&quot;: 250,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
            }
        }
    }
]</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Compte privé non suivi ou utilisateur bloqué):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;This action is unauthorized.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Utilisateur introuvable):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Not Found&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-users--userId--challenges-abandoned" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-users--userId--challenges-abandoned"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-users--userId--challenges-abandoned"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-users--userId--challenges-abandoned" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-users--userId--challenges-abandoned">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-users--userId--challenges-abandoned" data-method="GET"
      data-path="api/users/{userId}/challenges/abandoned"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-users--userId--challenges-abandoned', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-users--userId--challenges-abandoned"
                    onclick="tryItOut('GETapi-users--userId--challenges-abandoned');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-users--userId--challenges-abandoned"
                    onclick="cancelTryOut('GETapi-users--userId--challenges-abandoned');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-users--userId--challenges-abandoned"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/users/{userId}/challenges/abandoned</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-users--userId--challenges-abandoned"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-users--userId--challenges-abandoned"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-users--userId--challenges-abandoned"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="GETapi-users--userId--challenges-abandoned"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>userId</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="userId"                data-endpoint="GETapi-users--userId--challenges-abandoned"
               value="12"
               data-component="url">
    <br>
<p>Identifiant de l'utilisateur. Example: <code>12</code></p>
            </div>
                    </form>

                    <h2 id="utilisateurs-GETapi-users--userId--challenges-next">Défis à venir d&#039;un utilisateur</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Défis non terminés dont la date de début est future.</p>

<span id="example-requests-GETapi-users--userId--challenges-next">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/users/12/challenges/next" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/users/12/challenges/next"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/users/12/challenges/next';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-GETapi-users--userId--challenges-next">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">[
    {
        &quot;id&quot;: 105,
        &quot;category_id&quot;: 1,
        &quot;author_id&quot;: 12,
        &quot;title&quot;: &quot;Une semaine sans voiture&quot;,
        &quot;description&quot;: &quot;Je vais au travail &agrave; v&eacute;lo toute la semaine.&quot;,
        &quot;image&quot;: &quot;public/posts/105.jpg&quot;,
        &quot;position&quot;: &quot;Lyon&quot;,
        &quot;type&quot;: &quot;challenge&quot;,
        &quot;level&quot;: &quot;medium&quot;,
        &quot;start_date&quot;: &quot;2026-11-03&quot;,
        &quot;end_date&quot;: &quot;2026-11-09&quot;,
        &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
        &quot;user_post_participation&quot;: [
            {
                &quot;id&quot;: 310,
                &quot;participant_id&quot;: 12,
                &quot;post_id&quot;: 105,
                &quot;is_completed&quot;: false,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;users&quot;: {
                    &quot;id&quot;: 12,
                    &quot;username&quot;: &quot;camille_verte&quot;,
                    &quot;email&quot;: &quot;camille_verte@example.com&quot;,
                    &quot;image&quot;: &quot;public/users/camille_verte.jpg&quot;,
                    &quot;birthdate&quot;: &quot;1995-04-18&quot;,
                    &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
                    &quot;position&quot;: &quot;Lyon&quot;,
                    &quot;is_private&quot;: false,
                    &quot;badge_id&quot;: 2,
                    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
                }
            },
            {
                &quot;id&quot;: 311,
                &quot;participant_id&quot;: 27,
                &quot;post_id&quot;: 105,
                &quot;is_completed&quot;: false,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;users&quot;: {
                    &quot;id&quot;: 27,
                    &quot;username&quot;: &quot;leo_velo&quot;,
                    &quot;email&quot;: &quot;leo_velo@example.com&quot;,
                    &quot;image&quot;: &quot;public/users/leo_velo.jpg&quot;,
                    &quot;birthdate&quot;: &quot;1995-04-18&quot;,
                    &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
                    &quot;position&quot;: &quot;Lyon&quot;,
                    &quot;is_private&quot;: false,
                    &quot;badge_id&quot;: 2,
                    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
                }
            }
        ],
        &quot;category&quot;: {
            &quot;id&quot;: 1,
            &quot;title&quot;: &quot;Mobilit&eacute;&quot;,
            &quot;image&quot;: null,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
        },
        &quot;tags&quot;: [
            {
                &quot;id&quot;: 4,
                &quot;label&quot;: &quot;velo&quot;
            },
            {
                &quot;id&quot;: 9,
                &quot;label&quot;: &quot;mobilite-douce&quot;
            }
        ],
        &quot;like&quot;: [
            {
                &quot;id&quot;: 540,
                &quot;post_id&quot;: 105,
                &quot;user_id&quot;: 27,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
            }
        ],
        &quot;comment&quot;: [
            {
                &quot;id&quot;: 88,
                &quot;post_id&quot;: 105,
                &quot;author_id&quot;: 27,
                &quot;content&quot;: &quot;Je te rejoins !&quot;,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;users&quot;: {
                    &quot;id&quot;: 27,
                    &quot;username&quot;: &quot;leo_velo&quot;,
                    &quot;email&quot;: &quot;leo_velo@example.com&quot;,
                    &quot;image&quot;: &quot;public/users/leo_velo.jpg&quot;,
                    &quot;birthdate&quot;: &quot;1995-04-18&quot;,
                    &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
                    &quot;position&quot;: &quot;Lyon&quot;,
                    &quot;is_private&quot;: false,
                    &quot;badge_id&quot;: 2,
                    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
                }
            }
        ],
        &quot;user&quot;: {
            &quot;id&quot;: 12,
            &quot;username&quot;: &quot;camille_verte&quot;,
            &quot;email&quot;: &quot;camille_verte@example.com&quot;,
            &quot;image&quot;: &quot;public/users/camille_verte.jpg&quot;,
            &quot;birthdate&quot;: &quot;1995-04-18&quot;,
            &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
            &quot;position&quot;: &quot;Lyon&quot;,
            &quot;is_private&quot;: false,
            &quot;badge_id&quot;: 2,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;badge&quot;: {
                &quot;id&quot;: 2,
                &quot;title&quot;: &quot;Bourgeon Actif&quot;,
                &quot;image&quot;: null,
                &quot;type&quot;: &quot;badge&quot;,
                &quot;point&quot;: 250,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
            }
        }
    }
]</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Compte privé non suivi ou utilisateur bloqué):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;This action is unauthorized.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Utilisateur introuvable):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Not Found&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-users--userId--challenges-next" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-users--userId--challenges-next"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-users--userId--challenges-next"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-users--userId--challenges-next" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-users--userId--challenges-next">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-users--userId--challenges-next" data-method="GET"
      data-path="api/users/{userId}/challenges/next"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-users--userId--challenges-next', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-users--userId--challenges-next"
                    onclick="tryItOut('GETapi-users--userId--challenges-next');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-users--userId--challenges-next"
                    onclick="cancelTryOut('GETapi-users--userId--challenges-next');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-users--userId--challenges-next"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/users/{userId}/challenges/next</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-users--userId--challenges-next"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-users--userId--challenges-next"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-users--userId--challenges-next"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="GETapi-users--userId--challenges-next"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>userId</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="userId"                data-endpoint="GETapi-users--userId--challenges-next"
               value="12"
               data-component="url">
    <br>
<p>Identifiant de l'utilisateur. Example: <code>12</code></p>
            </div>
                    </form>

                    <h2 id="utilisateurs-GETapi-users--userId--posts">Participations d&#039;un utilisateur</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Toutes les participations (actions et défis) avec la publication associée (<code>posts</code>).</p>

<span id="example-requests-GETapi-users--userId--posts">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/users/12/posts" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/users/12/posts"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/users/12/posts';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-GETapi-users--userId--posts">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">[
    {
        &quot;id&quot;: 310,
        &quot;participant_id&quot;: 12,
        &quot;post_id&quot;: 105,
        &quot;is_completed&quot;: false,
        &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
        &quot;posts&quot;: {
            &quot;id&quot;: 105,
            &quot;category_id&quot;: 1,
            &quot;author_id&quot;: 12,
            &quot;title&quot;: &quot;Une semaine sans voiture&quot;,
            &quot;description&quot;: &quot;Je vais au travail &agrave; v&eacute;lo toute la semaine.&quot;,
            &quot;image&quot;: &quot;public/posts/105.jpg&quot;,
            &quot;position&quot;: &quot;Lyon&quot;,
            &quot;type&quot;: &quot;challenge&quot;,
            &quot;level&quot;: &quot;medium&quot;,
            &quot;start_date&quot;: &quot;2026-11-03&quot;,
            &quot;end_date&quot;: &quot;2026-11-09&quot;,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
        }
    }
]</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Compte privé non suivi ou utilisateur bloqué):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;This action is unauthorized.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Utilisateur introuvable):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Not Found&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-users--userId--posts" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-users--userId--posts"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-users--userId--posts"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-users--userId--posts" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-users--userId--posts">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-users--userId--posts" data-method="GET"
      data-path="api/users/{userId}/posts"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-users--userId--posts', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-users--userId--posts"
                    onclick="tryItOut('GETapi-users--userId--posts');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-users--userId--posts"
                    onclick="cancelTryOut('GETapi-users--userId--posts');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-users--userId--posts"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/users/{userId}/posts</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-users--userId--posts"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-users--userId--posts"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-users--userId--posts"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="GETapi-users--userId--posts"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>userId</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="userId"                data-endpoint="GETapi-users--userId--posts"
               value="12"
               data-component="url">
    <br>
<p>Identifiant de l'utilisateur. Example: <code>12</code></p>
            </div>
                    </form>

                <h1 id="publications">Publications</h1>

    

                                <h2 id="publications-GETapi-posts-by-tag--tag-">Publications par tag</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Publications portant exactement ce tag.</p>

<span id="example-requests-GETapi-posts-by-tag--tag-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/posts-by-tag/velo" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/posts-by-tag/velo"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/posts-by-tag/velo';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-GETapi-posts-by-tag--tag-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">[
    {
        &quot;id&quot;: 105,
        &quot;category_id&quot;: 1,
        &quot;author_id&quot;: 12,
        &quot;title&quot;: &quot;Une semaine sans voiture&quot;,
        &quot;description&quot;: &quot;Je vais au travail &agrave; v&eacute;lo toute la semaine.&quot;,
        &quot;image&quot;: &quot;public/posts/105.jpg&quot;,
        &quot;position&quot;: &quot;Lyon&quot;,
        &quot;type&quot;: &quot;challenge&quot;,
        &quot;level&quot;: &quot;medium&quot;,
        &quot;start_date&quot;: &quot;2026-11-03&quot;,
        &quot;end_date&quot;: &quot;2026-11-09&quot;,
        &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
        &quot;user_post_participation&quot;: [
            {
                &quot;id&quot;: 310,
                &quot;participant_id&quot;: 12,
                &quot;post_id&quot;: 105,
                &quot;is_completed&quot;: false,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;users&quot;: {
                    &quot;id&quot;: 12,
                    &quot;username&quot;: &quot;camille_verte&quot;,
                    &quot;email&quot;: &quot;camille_verte@example.com&quot;,
                    &quot;image&quot;: &quot;public/users/camille_verte.jpg&quot;,
                    &quot;birthdate&quot;: &quot;1995-04-18&quot;,
                    &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
                    &quot;position&quot;: &quot;Lyon&quot;,
                    &quot;is_private&quot;: false,
                    &quot;badge_id&quot;: 2,
                    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
                }
            },
            {
                &quot;id&quot;: 311,
                &quot;participant_id&quot;: 27,
                &quot;post_id&quot;: 105,
                &quot;is_completed&quot;: false,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;users&quot;: {
                    &quot;id&quot;: 27,
                    &quot;username&quot;: &quot;leo_velo&quot;,
                    &quot;email&quot;: &quot;leo_velo@example.com&quot;,
                    &quot;image&quot;: &quot;public/users/leo_velo.jpg&quot;,
                    &quot;birthdate&quot;: &quot;1995-04-18&quot;,
                    &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
                    &quot;position&quot;: &quot;Lyon&quot;,
                    &quot;is_private&quot;: false,
                    &quot;badge_id&quot;: 2,
                    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
                }
            }
        ],
        &quot;category&quot;: {
            &quot;id&quot;: 1,
            &quot;title&quot;: &quot;Mobilit&eacute;&quot;,
            &quot;image&quot;: null,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
        },
        &quot;tags&quot;: [
            {
                &quot;id&quot;: 4,
                &quot;label&quot;: &quot;velo&quot;
            },
            {
                &quot;id&quot;: 9,
                &quot;label&quot;: &quot;mobilite-douce&quot;
            }
        ],
        &quot;like&quot;: [
            {
                &quot;id&quot;: 540,
                &quot;post_id&quot;: 105,
                &quot;user_id&quot;: 27,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
            }
        ],
        &quot;comment&quot;: [
            {
                &quot;id&quot;: 88,
                &quot;post_id&quot;: 105,
                &quot;author_id&quot;: 27,
                &quot;content&quot;: &quot;Je te rejoins !&quot;,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;users&quot;: {
                    &quot;id&quot;: 27,
                    &quot;username&quot;: &quot;leo_velo&quot;,
                    &quot;email&quot;: &quot;leo_velo@example.com&quot;,
                    &quot;image&quot;: &quot;public/users/leo_velo.jpg&quot;,
                    &quot;birthdate&quot;: &quot;1995-04-18&quot;,
                    &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
                    &quot;position&quot;: &quot;Lyon&quot;,
                    &quot;is_private&quot;: false,
                    &quot;badge_id&quot;: 2,
                    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
                }
            }
        ],
        &quot;user&quot;: {
            &quot;id&quot;: 12,
            &quot;username&quot;: &quot;camille_verte&quot;,
            &quot;email&quot;: &quot;camille_verte@example.com&quot;,
            &quot;image&quot;: &quot;public/users/camille_verte.jpg&quot;,
            &quot;birthdate&quot;: &quot;1995-04-18&quot;,
            &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
            &quot;position&quot;: &quot;Lyon&quot;,
            &quot;is_private&quot;: false,
            &quot;badge_id&quot;: 2,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;badge&quot;: {
                &quot;id&quot;: 2,
                &quot;title&quot;: &quot;Bourgeon Actif&quot;,
                &quot;image&quot;: null,
                &quot;type&quot;: &quot;badge&quot;,
                &quot;point&quot;: 250,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
            }
        }
    }
]</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Tag introuvable):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;error&quot;: &quot;Tag not found.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-posts-by-tag--tag-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-posts-by-tag--tag-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-posts-by-tag--tag-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-posts-by-tag--tag-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-posts-by-tag--tag-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-posts-by-tag--tag-" data-method="GET"
      data-path="api/posts-by-tag/{tag}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-posts-by-tag--tag-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-posts-by-tag--tag-"
                    onclick="tryItOut('GETapi-posts-by-tag--tag-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-posts-by-tag--tag-"
                    onclick="cancelTryOut('GETapi-posts-by-tag--tag-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-posts-by-tag--tag-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/posts-by-tag/{tag}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-posts-by-tag--tag-"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-posts-by-tag--tag-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-posts-by-tag--tag-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="GETapi-posts-by-tag--tag-"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>tag</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="tag"                data-endpoint="GETapi-posts-by-tag--tag-"
               value="velo"
               data-component="url">
    <br>
<p>Libellé exact du tag. Example: <code>velo</code></p>
            </div>
                    </form>

                    <h2 id="publications-GETapi-posts">Fil d&#039;actualité</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Publications de la plus récente à la plus ancienne, 8 par page. Les publications non visibles (compte privé non suivi, blocage) sont retirées : une page peut contenir moins de 8 éléments.</p>

<span id="example-requests-GETapi-posts">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/posts?page=1" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/posts"
);

const params = {
    "page": "1",
};
Object.keys(params)
    .forEach(key =&gt; url.searchParams.append(key, params[key]));

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/posts';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
        'query' =&gt; [
            'page' =&gt; '1',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-GETapi-posts">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">[
    {
        &quot;id&quot;: 105,
        &quot;category_id&quot;: 1,
        &quot;author_id&quot;: 12,
        &quot;title&quot;: &quot;Une semaine sans voiture&quot;,
        &quot;description&quot;: &quot;Je vais au travail &agrave; v&eacute;lo toute la semaine.&quot;,
        &quot;image&quot;: &quot;public/posts/105.jpg&quot;,
        &quot;position&quot;: &quot;Lyon&quot;,
        &quot;type&quot;: &quot;challenge&quot;,
        &quot;level&quot;: &quot;medium&quot;,
        &quot;start_date&quot;: &quot;2026-11-03&quot;,
        &quot;end_date&quot;: &quot;2026-11-09&quot;,
        &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
        &quot;user_post_participation&quot;: [
            {
                &quot;id&quot;: 310,
                &quot;participant_id&quot;: 12,
                &quot;post_id&quot;: 105,
                &quot;is_completed&quot;: false,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;users&quot;: {
                    &quot;id&quot;: 12,
                    &quot;username&quot;: &quot;camille_verte&quot;,
                    &quot;email&quot;: &quot;camille_verte@example.com&quot;,
                    &quot;image&quot;: &quot;public/users/camille_verte.jpg&quot;,
                    &quot;birthdate&quot;: &quot;1995-04-18&quot;,
                    &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
                    &quot;position&quot;: &quot;Lyon&quot;,
                    &quot;is_private&quot;: false,
                    &quot;badge_id&quot;: 2,
                    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
                }
            },
            {
                &quot;id&quot;: 311,
                &quot;participant_id&quot;: 27,
                &quot;post_id&quot;: 105,
                &quot;is_completed&quot;: false,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;users&quot;: {
                    &quot;id&quot;: 27,
                    &quot;username&quot;: &quot;leo_velo&quot;,
                    &quot;email&quot;: &quot;leo_velo@example.com&quot;,
                    &quot;image&quot;: &quot;public/users/leo_velo.jpg&quot;,
                    &quot;birthdate&quot;: &quot;1995-04-18&quot;,
                    &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
                    &quot;position&quot;: &quot;Lyon&quot;,
                    &quot;is_private&quot;: false,
                    &quot;badge_id&quot;: 2,
                    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
                }
            }
        ],
        &quot;category&quot;: {
            &quot;id&quot;: 1,
            &quot;title&quot;: &quot;Mobilit&eacute;&quot;,
            &quot;image&quot;: null,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
        },
        &quot;tags&quot;: [
            {
                &quot;id&quot;: 4,
                &quot;label&quot;: &quot;velo&quot;
            },
            {
                &quot;id&quot;: 9,
                &quot;label&quot;: &quot;mobilite-douce&quot;
            }
        ],
        &quot;like&quot;: [
            {
                &quot;id&quot;: 540,
                &quot;post_id&quot;: 105,
                &quot;user_id&quot;: 27,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
            }
        ],
        &quot;comment&quot;: [
            {
                &quot;id&quot;: 88,
                &quot;post_id&quot;: 105,
                &quot;author_id&quot;: 27,
                &quot;content&quot;: &quot;Je te rejoins !&quot;,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;users&quot;: {
                    &quot;id&quot;: 27,
                    &quot;username&quot;: &quot;leo_velo&quot;,
                    &quot;email&quot;: &quot;leo_velo@example.com&quot;,
                    &quot;image&quot;: &quot;public/users/leo_velo.jpg&quot;,
                    &quot;birthdate&quot;: &quot;1995-04-18&quot;,
                    &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
                    &quot;position&quot;: &quot;Lyon&quot;,
                    &quot;is_private&quot;: false,
                    &quot;badge_id&quot;: 2,
                    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
                }
            }
        ],
        &quot;user&quot;: {
            &quot;id&quot;: 12,
            &quot;username&quot;: &quot;camille_verte&quot;,
            &quot;email&quot;: &quot;camille_verte@example.com&quot;,
            &quot;image&quot;: &quot;public/users/camille_verte.jpg&quot;,
            &quot;birthdate&quot;: &quot;1995-04-18&quot;,
            &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
            &quot;position&quot;: &quot;Lyon&quot;,
            &quot;is_private&quot;: false,
            &quot;badge_id&quot;: 2,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;badge&quot;: {
                &quot;id&quot;: 2,
                &quot;title&quot;: &quot;Bourgeon Actif&quot;,
                &quot;image&quot;: null,
                &quot;type&quot;: &quot;badge&quot;,
                &quot;point&quot;: 250,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
            }
        }
    }
]</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-posts" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-posts"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-posts"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-posts" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-posts">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-posts" data-method="GET"
      data-path="api/posts"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-posts', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-posts"
                    onclick="tryItOut('GETapi-posts');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-posts"
                    onclick="cancelTryOut('GETapi-posts');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-posts"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/posts</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-posts"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-posts"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-posts"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="GETapi-posts"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Query Parameters</b></h4>
                                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>page</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="page"                data-endpoint="GETapi-posts"
               value="1"
               data-component="query">
    <br>
<p>Numéro de page, à partir de 1. Example: <code>1</code></p>
            </div>
                </form>

    <h3>Response</h3>
    <h4 class="fancy-heading-panel"><b>Response Fields</b></h4>
    <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>type</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
<br>
<p><code>action</code> (geste réalisé) ou <code>challenge</code> (défi sur une période).</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>level</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
<br>
<p><code>easy</code> (10 pts/jour), <code>medium</code> (20) ou <code>hard</code> (30).</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>user_post_participation</code></b>&nbsp;&nbsp;
<small>object[]</small>&nbsp;
 &nbsp;
 &nbsp;
<br>
<p>Participants, avec l'utilisateur dans <code>users</code>.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>like</code></b>&nbsp;&nbsp;
<small>object[]</small>&nbsp;
 &nbsp;
 &nbsp;
<br>

        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>comment</code></b>&nbsp;&nbsp;
<small>object[]</small>&nbsp;
 &nbsp;
 &nbsp;
<br>
<p>Commentaires, avec leur auteur dans <code>users</code>.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>user</code></b>&nbsp;&nbsp;
<small>object</small>&nbsp;
 &nbsp;
 &nbsp;
<br>
<p>Auteur (null s'il a supprimé son compte), avec son badge.</p>
        </div>
                        <h2 id="publications-POSTapi-posts">Créer une publication</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>L'auteur devient participant. Une <strong>action</strong> rapporte ses points immédiatement ; un <strong>défi</strong> rapporte ses points quand le participant le termine.</p>

<span id="example-requests-POSTapi-posts">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/posts" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}" \
    --data "{
    \"category_id\": 1,
    \"tags\": [
        {
            \"label\": \"velo\"
        }
    ],
    \"title\": \"Une semaine sans voiture\",
    \"description\": \"Je vais au travail à vélo toute la semaine.\",
    \"position\": \"Lyon\",
    \"type\": \"challenge\",
    \"level\": \"medium\",
    \"start_date\": \"2026-11-03\",
    \"end_date\": \"2026-11-09\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/posts"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};

let body = {
    "category_id": 1,
    "tags": [
        {
            "label": "velo"
        }
    ],
    "title": "Une semaine sans voiture",
    "description": "Je vais au travail à vélo toute la semaine.",
    "position": "Lyon",
    "type": "challenge",
    "level": "medium",
    "start_date": "2026-11-03",
    "end_date": "2026-11-09"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/posts';
$response = $client-&gt;post(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
        'json' =&gt; [
            'category_id' =&gt; 1,
            'tags' =&gt; [
                ['label' =&gt; 'velo'],
            ],
            'title' =&gt; 'Une semaine sans voiture',
            'description' =&gt; 'Je vais au travail à vélo toute la semaine.',
            'position' =&gt; 'Lyon',
            'type' =&gt; 'challenge',
            'level' =&gt; 'medium',
            'start_date' =&gt; '2026-11-03',
            'end_date' =&gt; '2026-11-09',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-POSTapi-posts">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;id&quot;: 105,
    &quot;category_id&quot;: 1,
    &quot;author_id&quot;: 12,
    &quot;title&quot;: &quot;Une semaine sans voiture&quot;,
    &quot;description&quot;: &quot;Je vais au travail &agrave; v&eacute;lo toute la semaine.&quot;,
    &quot;image&quot;: &quot;public/posts/105.jpg&quot;,
    &quot;position&quot;: &quot;Lyon&quot;,
    &quot;type&quot;: &quot;challenge&quot;,
    &quot;level&quot;: &quot;medium&quot;,
    &quot;start_date&quot;: &quot;2026-11-03&quot;,
    &quot;end_date&quot;: &quot;2026-11-09&quot;,
    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (400, Défi sans dates):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;error&quot;: &quot;Start date or end date can not be null.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Catégorie introuvable):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;error&quot;: &quot;Category not found.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Données invalides):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;The content field is required.&quot;,
    &quot;errors&quot;: {
        &quot;content&quot;: [
            &quot;The content field is required.&quot;
        ]
    }
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-posts" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-posts"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-posts"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-posts" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-posts">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-posts" data-method="POST"
      data-path="api/posts"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-posts', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-posts"
                    onclick="tryItOut('POSTapi-posts');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-posts"
                    onclick="cancelTryOut('POSTapi-posts');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-posts"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/posts</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-posts"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-posts"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-posts"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="POSTapi-posts"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>category_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="category_id"                data-endpoint="POSTapi-posts"
               value="1"
               data-component="body">
    <br>
<p>Catégorie existante. Example: <code>1</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
        <details>
            <summary style="padding-bottom: 10px;">
                <b style="line-height: 2;"><code>tags</code></b>&nbsp;&nbsp;
<small>object[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
<br>
<p>Tags ; créés s'ils n'existent pas.</p>
            </summary>
                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>label</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="tags.0.label"                data-endpoint="POSTapi-posts"
               value="velo"
               data-component="body">
    <br>
<p>Libellé du tag. Example: <code>velo</code></p>
                    </div>
                                    </details>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>title</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="title"                data-endpoint="POSTapi-posts"
               value="Une semaine sans voiture"
               data-component="body">
    <br>
<p>Titre (255 caractères max). Example: <code>Une semaine sans voiture</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>description</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="description"                data-endpoint="POSTapi-posts"
               value="Je vais au travail à vélo toute la semaine."
               data-component="body">
    <br>
<p>Description. Example: <code>Je vais au travail à vélo toute la semaine.</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>position</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="position"                data-endpoint="POSTapi-posts"
               value="Lyon"
               data-component="body">
    <br>
<p>Localisation (255 caractères max). Example: <code>Lyon</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>type</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="type"                data-endpoint="POSTapi-posts"
               value="challenge"
               data-component="body">
    <br>
<p><code>action</code> ou <code>challenge</code>. Example: <code>challenge</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>level</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="level"                data-endpoint="POSTapi-posts"
               value="medium"
               data-component="body">
    <br>
<p><code>easy</code>, <code>medium</code> ou <code>hard</code>. Example: <code>medium</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>start_date</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="start_date"                data-endpoint="POSTapi-posts"
               value="2026-11-03"
               data-component="body">
    <br>
<p>Date de début (YYYY-MM-DD). Obligatoire pour un défi. Example: <code>2026-11-03</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>end_date</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="end_date"                data-endpoint="POSTapi-posts"
               value="2026-11-09"
               data-component="body">
    <br>
<p>Date de fin (YYYY-MM-DD), postérieure ou égale à <code>start_date</code>. Obligatoire pour un défi. Example: <code>2026-11-09</code></p>
        </div>
        </form>

                    <h2 id="publications-GETapi-posts--id-">Détail d&#039;une publication</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-posts--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/posts/105" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/posts/105"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/posts/105';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-GETapi-posts--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;id&quot;: 105,
    &quot;category_id&quot;: 1,
    &quot;author_id&quot;: 12,
    &quot;title&quot;: &quot;Une semaine sans voiture&quot;,
    &quot;description&quot;: &quot;Je vais au travail &agrave; v&eacute;lo toute la semaine.&quot;,
    &quot;image&quot;: &quot;public/posts/105.jpg&quot;,
    &quot;position&quot;: &quot;Lyon&quot;,
    &quot;type&quot;: &quot;challenge&quot;,
    &quot;level&quot;: &quot;medium&quot;,
    &quot;start_date&quot;: &quot;2026-11-03&quot;,
    &quot;end_date&quot;: &quot;2026-11-09&quot;,
    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
    &quot;user_post_participation&quot;: [
        {
            &quot;id&quot;: 310,
            &quot;participant_id&quot;: 12,
            &quot;post_id&quot;: 105,
            &quot;is_completed&quot;: false,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;users&quot;: {
                &quot;id&quot;: 12,
                &quot;username&quot;: &quot;camille_verte&quot;,
                &quot;email&quot;: &quot;camille_verte@example.com&quot;,
                &quot;image&quot;: &quot;public/users/camille_verte.jpg&quot;,
                &quot;birthdate&quot;: &quot;1995-04-18&quot;,
                &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
                &quot;position&quot;: &quot;Lyon&quot;,
                &quot;is_private&quot;: false,
                &quot;badge_id&quot;: 2,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
            }
        },
        {
            &quot;id&quot;: 311,
            &quot;participant_id&quot;: 27,
            &quot;post_id&quot;: 105,
            &quot;is_completed&quot;: false,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;users&quot;: {
                &quot;id&quot;: 27,
                &quot;username&quot;: &quot;leo_velo&quot;,
                &quot;email&quot;: &quot;leo_velo@example.com&quot;,
                &quot;image&quot;: &quot;public/users/leo_velo.jpg&quot;,
                &quot;birthdate&quot;: &quot;1995-04-18&quot;,
                &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
                &quot;position&quot;: &quot;Lyon&quot;,
                &quot;is_private&quot;: false,
                &quot;badge_id&quot;: 2,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
            }
        }
    ],
    &quot;category&quot;: {
        &quot;id&quot;: 1,
        &quot;title&quot;: &quot;Mobilit&eacute;&quot;,
        &quot;image&quot;: null,
        &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
    },
    &quot;tags&quot;: [
        {
            &quot;id&quot;: 4,
            &quot;label&quot;: &quot;velo&quot;
        },
        {
            &quot;id&quot;: 9,
            &quot;label&quot;: &quot;mobilite-douce&quot;
        }
    ],
    &quot;like&quot;: [
        {
            &quot;id&quot;: 540,
            &quot;post_id&quot;: 105,
            &quot;user_id&quot;: 27,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
        }
    ],
    &quot;comment&quot;: [
        {
            &quot;id&quot;: 88,
            &quot;post_id&quot;: 105,
            &quot;author_id&quot;: 27,
            &quot;content&quot;: &quot;Je te rejoins !&quot;,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;users&quot;: {
                &quot;id&quot;: 27,
                &quot;username&quot;: &quot;leo_velo&quot;,
                &quot;email&quot;: &quot;leo_velo@example.com&quot;,
                &quot;image&quot;: &quot;public/users/leo_velo.jpg&quot;,
                &quot;birthdate&quot;: &quot;1995-04-18&quot;,
                &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
                &quot;position&quot;: &quot;Lyon&quot;,
                &quot;is_private&quot;: false,
                &quot;badge_id&quot;: 2,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
            }
        }
    ],
    &quot;user&quot;: {
        &quot;id&quot;: 12,
        &quot;username&quot;: &quot;camille_verte&quot;,
        &quot;email&quot;: &quot;camille_verte@example.com&quot;,
        &quot;image&quot;: &quot;public/users/camille_verte.jpg&quot;,
        &quot;birthdate&quot;: &quot;1995-04-18&quot;,
        &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
        &quot;position&quot;: &quot;Lyon&quot;,
        &quot;is_private&quot;: false,
        &quot;badge_id&quot;: 2,
        &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
        &quot;badge&quot;: {
            &quot;id&quot;: 2,
            &quot;title&quot;: &quot;Bourgeon Actif&quot;,
            &quot;image&quot;: null,
            &quot;type&quot;: &quot;badge&quot;,
            &quot;point&quot;: 250,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
        }
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Compte privé non suivi ou utilisateur bloqué):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;This action is unauthorized.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Publication introuvable):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Not Found&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-posts--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-posts--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-posts--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-posts--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-posts--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-posts--id-" data-method="GET"
      data-path="api/posts/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-posts--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-posts--id-"
                    onclick="tryItOut('GETapi-posts--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-posts--id-"
                    onclick="cancelTryOut('GETapi-posts--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-posts--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/posts/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-posts--id-"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-posts--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-posts--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="GETapi-posts--id-"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="GETapi-posts--id-"
               value="105"
               data-component="url">
    <br>
<p>Identifiant de la publication. Example: <code>105</code></p>
            </div>
                    </form>

    <h3>Response</h3>
    <h4 class="fancy-heading-panel"><b>Response Fields</b></h4>
    <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>type</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
<br>
<p><code>action</code> (geste réalisé) ou <code>challenge</code> (défi sur une période).</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>level</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
<br>
<p><code>easy</code> (10 pts/jour), <code>medium</code> (20) ou <code>hard</code> (30).</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>user_post_participation</code></b>&nbsp;&nbsp;
<small>object[]</small>&nbsp;
 &nbsp;
 &nbsp;
<br>
<p>Participants, avec l'utilisateur dans <code>users</code>.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>like</code></b>&nbsp;&nbsp;
<small>object[]</small>&nbsp;
 &nbsp;
 &nbsp;
<br>

        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>comment</code></b>&nbsp;&nbsp;
<small>object[]</small>&nbsp;
 &nbsp;
 &nbsp;
<br>
<p>Commentaires, avec leur auteur dans <code>users</code>.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>user</code></b>&nbsp;&nbsp;
<small>object</small>&nbsp;
 &nbsp;
 &nbsp;
<br>
<p>Auteur (null s'il a supprimé son compte), avec son badge.</p>
        </div>
                        <h2 id="publications-PUTapi-posts--id-">Modifier une publication</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Réservé à l'auteur, et seulement tant que personne d'autre ne participe. Pour une action, les points de l'auteur sont recalculés. Les tags envoyés remplacent les tags existants.</p>

<span id="example-requests-PUTapi-posts--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PUT \
    "http://localhost/api/posts/105" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}" \
    --data "{
    \"category_id\": 1,
    \"tags\": [
        {
            \"label\": \"velo\"
        }
    ],
    \"title\": \"Deux semaines sans voiture\",
    \"description\": \"Je prolonge le défi.\",
    \"position\": \"Lyon\",
    \"type\": \"challenge\",
    \"level\": \"hard\",
    \"start_date\": \"2026-11-03\",
    \"end_date\": \"2026-11-16\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/posts/105"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};

let body = {
    "category_id": 1,
    "tags": [
        {
            "label": "velo"
        }
    ],
    "title": "Deux semaines sans voiture",
    "description": "Je prolonge le défi.",
    "position": "Lyon",
    "type": "challenge",
    "level": "hard",
    "start_date": "2026-11-03",
    "end_date": "2026-11-16"
};

fetch(url, {
    method: "PUT",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/posts/105';
$response = $client-&gt;put(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
        'json' =&gt; [
            'category_id' =&gt; 1,
            'tags' =&gt; [
                ['label' =&gt; 'velo'],
            ],
            'title' =&gt; 'Deux semaines sans voiture',
            'description' =&gt; 'Je prolonge le défi.',
            'position' =&gt; 'Lyon',
            'type' =&gt; 'challenge',
            'level' =&gt; 'hard',
            'start_date' =&gt; '2026-11-03',
            'end_date' =&gt; '2026-11-16',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-PUTapi-posts--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;id&quot;: 105,
    &quot;category_id&quot;: 1,
    &quot;author_id&quot;: 12,
    &quot;title&quot;: &quot;Une semaine sans voiture&quot;,
    &quot;description&quot;: &quot;Je vais au travail &agrave; v&eacute;lo toute la semaine.&quot;,
    &quot;image&quot;: &quot;public/posts/105.jpg&quot;,
    &quot;position&quot;: &quot;Lyon&quot;,
    &quot;type&quot;: &quot;challenge&quot;,
    &quot;level&quot;: &quot;medium&quot;,
    &quot;start_date&quot;: &quot;2026-11-03&quot;,
    &quot;end_date&quot;: &quot;2026-11-09&quot;,
    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (400, Défi sans dates):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;error&quot;: &quot;Start date or end date can not be null.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Pas l&#039;auteur):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;This action is unauthorized.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Publication ou catégorie introuvable):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Not Found&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (409, Publication avec participants):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;error&quot;: &quot;You can not update a post with participants.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Données invalides):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;The content field is required.&quot;,
    &quot;errors&quot;: {
        &quot;content&quot;: [
            &quot;The content field is required.&quot;
        ]
    }
}</code>
 </pre>
    </span>
<span id="execution-results-PUTapi-posts--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PUTapi-posts--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PUTapi-posts--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PUTapi-posts--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PUTapi-posts--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PUTapi-posts--id-" data-method="PUT"
      data-path="api/posts/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PUTapi-posts--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PUTapi-posts--id-"
                    onclick="tryItOut('PUTapi-posts--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PUTapi-posts--id-"
                    onclick="cancelTryOut('PUTapi-posts--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PUTapi-posts--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-darkblue">PUT</small>
            <b><code>api/posts/{id}</code></b>
        </p>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/posts/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PUTapi-posts--id-"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PUTapi-posts--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PUTapi-posts--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="PUTapi-posts--id-"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="PUTapi-posts--id-"
               value="105"
               data-component="url">
    <br>
<p>Identifiant de la publication. Example: <code>105</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>category_id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="category_id"                data-endpoint="PUTapi-posts--id-"
               value="1"
               data-component="body">
    <br>
<p>Catégorie existante. Example: <code>1</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
        <details>
            <summary style="padding-bottom: 10px;">
                <b style="line-height: 2;"><code>tags</code></b>&nbsp;&nbsp;
<small>object[]</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
<br>
<p>Nouvelle liste complète de tags.</p>
            </summary>
                                                <div style="margin-left: 14px; clear: unset;">
                        <b style="line-height: 2;"><code>label</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="tags.0.label"                data-endpoint="PUTapi-posts--id-"
               value="velo"
               data-component="body">
    <br>
<p>Libellé du tag. Example: <code>velo</code></p>
                    </div>
                                    </details>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>title</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="title"                data-endpoint="PUTapi-posts--id-"
               value="Deux semaines sans voiture"
               data-component="body">
    <br>
<p>Titre (255 caractères max). Example: <code>Deux semaines sans voiture</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>description</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="description"                data-endpoint="PUTapi-posts--id-"
               value="Je prolonge le défi."
               data-component="body">
    <br>
<p>Description. Example: <code>Je prolonge le défi.</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>image</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="image"                data-endpoint="PUTapi-posts--id-"
               value=""
               data-component="body">
    <br>
<p>Ne pas utiliser : passer par <code>POST /api/posts/{postId}/uploadImage</code>.</p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>position</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="position"                data-endpoint="PUTapi-posts--id-"
               value="Lyon"
               data-component="body">
    <br>
<p>Localisation. Example: <code>Lyon</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>type</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="type"                data-endpoint="PUTapi-posts--id-"
               value="challenge"
               data-component="body">
    <br>
<p><code>action</code> ou <code>challenge</code>. Example: <code>challenge</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>level</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="level"                data-endpoint="PUTapi-posts--id-"
               value="hard"
               data-component="body">
    <br>
<p><code>easy</code>, <code>medium</code> ou <code>hard</code>. Example: <code>hard</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>start_date</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="start_date"                data-endpoint="PUTapi-posts--id-"
               value="2026-11-03"
               data-component="body">
    <br>
<p>Date de début (YYYY-MM-DD). Example: <code>2026-11-03</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>end_date</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="end_date"                data-endpoint="PUTapi-posts--id-"
               value="2026-11-16"
               data-component="body">
    <br>
<p>Date de fin (YYYY-MM-DD). Example: <code>2026-11-16</code></p>
        </div>
        </form>

                    <h2 id="publications-DELETEapi-posts--id-">Supprimer une publication</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Réservé à l'auteur. Supprime aussi likes, commentaires et participations.</p>

<span id="example-requests-DELETEapi-posts--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost/api/posts/105" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/posts/105"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/posts/105';
$response = $client-&gt;delete(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-DELETEapi-posts--id-">
            <blockquote>
            <p>Example response (200, Succès (corps vide)):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{}</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Pas l&#039;auteur):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;This action is unauthorized.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Publication introuvable):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Not Found&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-posts--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-posts--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-posts--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-posts--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-posts--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-posts--id-" data-method="DELETE"
      data-path="api/posts/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-posts--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-posts--id-"
                    onclick="tryItOut('DELETEapi-posts--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-posts--id-"
                    onclick="cancelTryOut('DELETEapi-posts--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-posts--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/posts/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="DELETEapi-posts--id-"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-posts--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-posts--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="DELETEapi-posts--id-"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="DELETEapi-posts--id-"
               value="105"
               data-component="url">
    <br>
<p>Identifiant de la publication. Example: <code>105</code></p>
            </div>
                    </form>

                <h1 id="participations">Participations</h1>

    

                                <h2 id="participations-GETapi-posts--postId--participants">Participants d&#039;une publication</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-posts--postId--participants">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/posts/105/participants" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/posts/105/participants"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/posts/105/participants';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-GETapi-posts--postId--participants">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">[
    {
        &quot;id&quot;: 310,
        &quot;participant_id&quot;: 12,
        &quot;post_id&quot;: 105,
        &quot;is_completed&quot;: false,
        &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
        &quot;users&quot;: {
            &quot;id&quot;: 12,
            &quot;username&quot;: &quot;camille_verte&quot;,
            &quot;email&quot;: &quot;camille_verte@example.com&quot;,
            &quot;image&quot;: &quot;public/users/camille_verte.jpg&quot;,
            &quot;birthdate&quot;: &quot;1995-04-18&quot;,
            &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
            &quot;position&quot;: &quot;Lyon&quot;,
            &quot;is_private&quot;: false,
            &quot;badge_id&quot;: 2,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
        }
    },
    {
        &quot;id&quot;: 311,
        &quot;participant_id&quot;: 27,
        &quot;post_id&quot;: 105,
        &quot;is_completed&quot;: false,
        &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
        &quot;users&quot;: {
            &quot;id&quot;: 27,
            &quot;username&quot;: &quot;leo_velo&quot;,
            &quot;email&quot;: &quot;leo_velo@example.com&quot;,
            &quot;image&quot;: &quot;public/users/leo_velo.jpg&quot;,
            &quot;birthdate&quot;: &quot;1995-04-18&quot;,
            &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
            &quot;position&quot;: &quot;Lyon&quot;,
            &quot;is_private&quot;: false,
            &quot;badge_id&quot;: 2,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
        }
    }
]</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-posts--postId--participants" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-posts--postId--participants"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-posts--postId--participants"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-posts--postId--participants" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-posts--postId--participants">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-posts--postId--participants" data-method="GET"
      data-path="api/posts/{postId}/participants"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-posts--postId--participants', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-posts--postId--participants"
                    onclick="tryItOut('GETapi-posts--postId--participants');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-posts--postId--participants"
                    onclick="cancelTryOut('GETapi-posts--postId--participants');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-posts--postId--participants"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/posts/{postId}/participants</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-posts--postId--participants"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-posts--postId--participants"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-posts--postId--participants"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="GETapi-posts--postId--participants"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>postId</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="postId"                data-endpoint="GETapi-posts--postId--participants"
               value="105"
               data-component="url">
    <br>
<p>Identifiant de la publication. Example: <code>105</code></p>
            </div>
                    </form>

                    <h2 id="participations-POSTapi-posts--postId--participants">Rejoindre un défi</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Crée une participation non terminée pour l'utilisateur connecté.</p>

<span id="example-requests-POSTapi-posts--postId--participants">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/posts/105/participants" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}" \
    --data "{
    \"is_completed\": false
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/posts/105/participants"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};

let body = {
    "is_completed": false
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/posts/105/participants';
$response = $client-&gt;post(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
        'json' =&gt; [
            'is_completed' =&gt; false,
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-POSTapi-posts--postId--participants">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;id&quot;: 310,
    &quot;participant_id&quot;: 12,
    &quot;post_id&quot;: 105,
    &quot;is_completed&quot;: false,
    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (400, Déjà participant):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;error&quot;: &quot;User already participate to this post.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Publication introuvable):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;error&quot;: &quot;Post not found.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-posts--postId--participants" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-posts--postId--participants"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-posts--postId--participants"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-posts--postId--participants" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-posts--postId--participants">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-posts--postId--participants" data-method="POST"
      data-path="api/posts/{postId}/participants"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-posts--postId--participants', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-posts--postId--participants"
                    onclick="tryItOut('POSTapi-posts--postId--participants');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-posts--postId--participants"
                    onclick="cancelTryOut('POSTapi-posts--postId--participants');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-posts--postId--participants"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/posts/{postId}/participants</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-posts--postId--participants"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-posts--postId--participants"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-posts--postId--participants"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="POSTapi-posts--postId--participants"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>postId</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="postId"                data-endpoint="POSTapi-posts--postId--participants"
               value="105"
               data-component="url">
    <br>
<p>Identifiant de la publication. Example: <code>105</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_completed</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="POSTapi-posts--postId--participants" style="display: none">
            <input type="radio" name="is_completed"
                   value="true"
                   data-endpoint="POSTapi-posts--postId--participants"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="POSTapi-posts--postId--participants" style="display: none">
            <input type="radio" name="is_completed"
                   value="false"
                   data-endpoint="POSTapi-posts--postId--participants"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>Ignoré : une participation commence toujours non terminée. Example: <code>false</code></p>
        </div>
        </form>

                    <h2 id="participations-PATCHapi-posts--postId--participants">Modifier ma participation</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Change l'état terminé / non terminé <strong>sans attribuer de points</strong>. Pour terminer un défi et gagner les points, utiliser <code>PATCH /api/posts/{postId}/participants/completed</code> (écart E-07).</p>

<span id="example-requests-PATCHapi-posts--postId--participants">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PATCH \
    "http://localhost/api/posts/105/participants" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}" \
    --data "{
    \"is_completed\": false
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/posts/105/participants"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};

let body = {
    "is_completed": false
};

fetch(url, {
    method: "PATCH",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/posts/105/participants';
$response = $client-&gt;patch(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
        'json' =&gt; [
            'is_completed' =&gt; false,
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-PATCHapi-posts--postId--participants">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;id&quot;: 310,
    &quot;participant_id&quot;: 12,
    &quot;post_id&quot;: 105,
    &quot;is_completed&quot;: false,
    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Participation introuvable):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Not Found&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Données invalides):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;The content field is required.&quot;,
    &quot;errors&quot;: {
        &quot;content&quot;: [
            &quot;The content field is required.&quot;
        ]
    }
}</code>
 </pre>
    </span>
<span id="execution-results-PATCHapi-posts--postId--participants" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PATCHapi-posts--postId--participants"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PATCHapi-posts--postId--participants"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PATCHapi-posts--postId--participants" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PATCHapi-posts--postId--participants">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PATCHapi-posts--postId--participants" data-method="PATCH"
      data-path="api/posts/{postId}/participants"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PATCHapi-posts--postId--participants', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PATCHapi-posts--postId--participants"
                    onclick="tryItOut('PATCHapi-posts--postId--participants');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PATCHapi-posts--postId--participants"
                    onclick="cancelTryOut('PATCHapi-posts--postId--participants');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PATCHapi-posts--postId--participants"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/posts/{postId}/participants</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PATCHapi-posts--postId--participants"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PATCHapi-posts--postId--participants"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PATCHapi-posts--postId--participants"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="PATCHapi-posts--postId--participants"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>postId</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="postId"                data-endpoint="PATCHapi-posts--postId--participants"
               value="105"
               data-component="url">
    <br>
<p>Identifiant de la publication. Example: <code>105</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>is_completed</code></b>&nbsp;&nbsp;
<small>boolean</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <label data-endpoint="PATCHapi-posts--postId--participants" style="display: none">
            <input type="radio" name="is_completed"
                   value="true"
                   data-endpoint="PATCHapi-posts--postId--participants"
                   data-component="body"             >
            <code>true</code>
        </label>
        <label data-endpoint="PATCHapi-posts--postId--participants" style="display: none">
            <input type="radio" name="is_completed"
                   value="false"
                   data-endpoint="PATCHapi-posts--postId--participants"
                   data-component="body"             >
            <code>false</code>
        </label>
    <br>
<p>État de la participation. Example: <code>false</code></p>
        </div>
        </form>

                    <h2 id="participations-DELETEapi-posts--postId--participants--userId-">Quitter un défi</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Supprime la participation de l'utilisateur <code>userId</code> (attendu : soi-même, écart E-07).</p>

<span id="example-requests-DELETEapi-posts--postId--participants--userId-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost/api/posts/105/participants/12" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/posts/105/participants/12"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/posts/105/participants/12';
$response = $client-&gt;delete(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-DELETEapi-posts--postId--participants--userId-">
            <blockquote>
            <p>Example response (200, Succès (corps vide)):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{}</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Participation introuvable):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Not Found&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-posts--postId--participants--userId-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-posts--postId--participants--userId-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-posts--postId--participants--userId-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-posts--postId--participants--userId-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-posts--postId--participants--userId-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-posts--postId--participants--userId-" data-method="DELETE"
      data-path="api/posts/{postId}/participants/{userId}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-posts--postId--participants--userId-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-posts--postId--participants--userId-"
                    onclick="tryItOut('DELETEapi-posts--postId--participants--userId-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-posts--postId--participants--userId-"
                    onclick="cancelTryOut('DELETEapi-posts--postId--participants--userId-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-posts--postId--participants--userId-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/posts/{postId}/participants/{userId}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="DELETEapi-posts--postId--participants--userId-"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-posts--postId--participants--userId-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-posts--postId--participants--userId-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="DELETEapi-posts--postId--participants--userId-"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>postId</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="postId"                data-endpoint="DELETEapi-posts--postId--participants--userId-"
               value="105"
               data-component="url">
    <br>
<p>Identifiant de la publication. Example: <code>105</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>userId</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="userId"                data-endpoint="DELETEapi-posts--postId--participants--userId-"
               value="12"
               data-component="url">
    <br>
<p>Identifiant de l'utilisateur. Example: <code>12</code></p>
            </div>
                    </form>

                    <h2 id="participations-PATCHapi-posts--postId--participants-completed">Terminer un défi</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Marque ma participation comme terminée, m'attribue les points du défi (niveau × nombre de jours) et recalcule mon badge. <strong>Écart E-07</strong> : pas de protection contre un double appel.</p>

<span id="example-requests-PATCHapi-posts--postId--participants-completed">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PATCH \
    "http://localhost/api/posts/105/participants/completed" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/posts/105/participants/completed"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};


fetch(url, {
    method: "PATCH",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/posts/105/participants/completed';
$response = $client-&gt;patch(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-PATCHapi-posts--postId--participants-completed">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;id&quot;: 310,
    &quot;participant_id&quot;: 12,
    &quot;post_id&quot;: 105,
    &quot;is_completed&quot;: false,
    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Participation ou publication introuvable):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Not Found&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-PATCHapi-posts--postId--participants-completed" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PATCHapi-posts--postId--participants-completed"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PATCHapi-posts--postId--participants-completed"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PATCHapi-posts--postId--participants-completed" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PATCHapi-posts--postId--participants-completed">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PATCHapi-posts--postId--participants-completed" data-method="PATCH"
      data-path="api/posts/{postId}/participants/completed"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PATCHapi-posts--postId--participants-completed', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PATCHapi-posts--postId--participants-completed"
                    onclick="tryItOut('PATCHapi-posts--postId--participants-completed');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PATCHapi-posts--postId--participants-completed"
                    onclick="cancelTryOut('PATCHapi-posts--postId--participants-completed');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PATCHapi-posts--postId--participants-completed"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/posts/{postId}/participants/completed</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PATCHapi-posts--postId--participants-completed"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PATCHapi-posts--postId--participants-completed"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PATCHapi-posts--postId--participants-completed"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="PATCHapi-posts--postId--participants-completed"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>postId</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="postId"                data-endpoint="PATCHapi-posts--postId--participants-completed"
               value="105"
               data-component="url">
    <br>
<p>Identifiant de la publication. Example: <code>105</code></p>
            </div>
                    </form>

                <h1 id="likes">Likes</h1>

    

                                <h2 id="likes-POSTapi-posts--postId--likes">Liker une publication</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Notifie l'auteur de la publication.</p>

<span id="example-requests-POSTapi-posts--postId--likes">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/posts/105/likes" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/posts/105/likes"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/posts/105/likes';
$response = $client-&gt;post(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-POSTapi-posts--postId--likes">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;id&quot;: 540,
    &quot;post_id&quot;: 105,
    &quot;user_id&quot;: 27,
    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (400, Déjà liké):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;error&quot;: &quot;Post already liked.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Publication introuvable):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;error&quot;: &quot;Post not found.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-posts--postId--likes" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-posts--postId--likes"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-posts--postId--likes"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-posts--postId--likes" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-posts--postId--likes">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-posts--postId--likes" data-method="POST"
      data-path="api/posts/{postId}/likes"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-posts--postId--likes', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-posts--postId--likes"
                    onclick="tryItOut('POSTapi-posts--postId--likes');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-posts--postId--likes"
                    onclick="cancelTryOut('POSTapi-posts--postId--likes');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-posts--postId--likes"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/posts/{postId}/likes</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-posts--postId--likes"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-posts--postId--likes"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-posts--postId--likes"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="POSTapi-posts--postId--likes"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>postId</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="postId"                data-endpoint="POSTapi-posts--postId--likes"
               value="105"
               data-component="url">
    <br>
<p>Identifiant de la publication. Example: <code>105</code></p>
            </div>
                    </form>

                    <h2 id="likes-DELETEapi-posts--postId--likes">Retirer son like</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-DELETEapi-posts--postId--likes">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost/api/posts/105/likes" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/posts/105/likes"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/posts/105/likes';
$response = $client-&gt;delete(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-DELETEapi-posts--postId--likes">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">&quot;like deleted&quot;</code>
 </pre>
            <blockquote>
            <p>Example response (400, Pas de like):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;error&quot;: &quot;Post not liked.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Publication introuvable):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;error&quot;: &quot;Post not found.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-posts--postId--likes" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-posts--postId--likes"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-posts--postId--likes"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-posts--postId--likes" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-posts--postId--likes">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-posts--postId--likes" data-method="DELETE"
      data-path="api/posts/{postId}/likes"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-posts--postId--likes', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-posts--postId--likes"
                    onclick="tryItOut('DELETEapi-posts--postId--likes');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-posts--postId--likes"
                    onclick="cancelTryOut('DELETEapi-posts--postId--likes');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-posts--postId--likes"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/posts/{postId}/likes</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="DELETEapi-posts--postId--likes"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-posts--postId--likes"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-posts--postId--likes"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="DELETEapi-posts--postId--likes"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>postId</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="postId"                data-endpoint="DELETEapi-posts--postId--likes"
               value="105"
               data-component="url">
    <br>
<p>Identifiant de la publication. Example: <code>105</code></p>
            </div>
                    </form>

                <h1 id="commentaires">Commentaires</h1>

    

                                <h2 id="commentaires-POSTapi-posts--postId--comments">Commenter une publication</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Notifie tous les participants, sauf l'auteur du commentaire.</p>

<span id="example-requests-POSTapi-posts--postId--comments">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/posts/105/comments" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}" \
    --data "{
    \"content\": \"Je te rejoins !\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/posts/105/comments"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};

let body = {
    "content": "Je te rejoins !"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/posts/105/comments';
$response = $client-&gt;post(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
        'json' =&gt; [
            'content' =&gt; 'Je te rejoins !',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-POSTapi-posts--postId--comments">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;id&quot;: 88,
    &quot;post_id&quot;: 105,
    &quot;author_id&quot;: 27,
    &quot;content&quot;: &quot;Je te rejoins !&quot;,
    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Publication introuvable):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Not Found&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Données invalides):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;The content field is required.&quot;,
    &quot;errors&quot;: {
        &quot;content&quot;: [
            &quot;The content field is required.&quot;
        ]
    }
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-posts--postId--comments" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-posts--postId--comments"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-posts--postId--comments"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-posts--postId--comments" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-posts--postId--comments">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-posts--postId--comments" data-method="POST"
      data-path="api/posts/{postId}/comments"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-posts--postId--comments', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-posts--postId--comments"
                    onclick="tryItOut('POSTapi-posts--postId--comments');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-posts--postId--comments"
                    onclick="cancelTryOut('POSTapi-posts--postId--comments');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-posts--postId--comments"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/posts/{postId}/comments</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-posts--postId--comments"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-posts--postId--comments"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-posts--postId--comments"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="POSTapi-posts--postId--comments"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>postId</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="postId"                data-endpoint="POSTapi-posts--postId--comments"
               value="105"
               data-component="url">
    <br>
<p>Identifiant de la publication. Example: <code>105</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>content</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="content"                data-endpoint="POSTapi-posts--postId--comments"
               value="Je te rejoins !"
               data-component="body">
    <br>
<p>Texte du commentaire. Example: <code>Je te rejoins !</code></p>
        </div>
        </form>

                    <h2 id="commentaires-PATCHapi-posts-comments--id-">Modifier un commentaire</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Réservé à l'auteur du commentaire.</p>

<span id="example-requests-PATCHapi-posts-comments--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request PATCH \
    "http://localhost/api/posts/comments/88" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}" \
    --data "{
    \"content\": \"Je te rejoins dès lundi !\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/posts/comments/88"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};

let body = {
    "content": "Je te rejoins dès lundi !"
};

fetch(url, {
    method: "PATCH",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/posts/comments/88';
$response = $client-&gt;patch(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
        'json' =&gt; [
            'content' =&gt; 'Je te rejoins dès lundi !',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-PATCHapi-posts-comments--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;id&quot;: 88,
    &quot;post_id&quot;: 105,
    &quot;author_id&quot;: 27,
    &quot;content&quot;: &quot;Je te rejoins !&quot;,
    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Pas l&#039;auteur):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;This action is unauthorized.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Commentaire introuvable):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Not Found&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Données invalides):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;The content field is required.&quot;,
    &quot;errors&quot;: {
        &quot;content&quot;: [
            &quot;The content field is required.&quot;
        ]
    }
}</code>
 </pre>
    </span>
<span id="execution-results-PATCHapi-posts-comments--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-PATCHapi-posts-comments--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-PATCHapi-posts-comments--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-PATCHapi-posts-comments--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-PATCHapi-posts-comments--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-PATCHapi-posts-comments--id-" data-method="PATCH"
      data-path="api/posts/comments/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('PATCHapi-posts-comments--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-PATCHapi-posts-comments--id-"
                    onclick="tryItOut('PATCHapi-posts-comments--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-PATCHapi-posts-comments--id-"
                    onclick="cancelTryOut('PATCHapi-posts-comments--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-PATCHapi-posts-comments--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-purple">PATCH</small>
            <b><code>api/posts/comments/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="PATCHapi-posts-comments--id-"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="PATCHapi-posts-comments--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="PATCHapi-posts-comments--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="PATCHapi-posts-comments--id-"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="PATCHapi-posts-comments--id-"
               value="88"
               data-component="url">
    <br>
<p>Identifiant du commentaire. Example: <code>88</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>content</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="content"                data-endpoint="PATCHapi-posts-comments--id-"
               value="Je te rejoins dès lundi !"
               data-component="body">
    <br>
<p>Nouveau texte. Example: <code>Je te rejoins dès lundi !</code></p>
        </div>
        </form>

                    <h2 id="commentaires-DELETEapi-posts-comments--id-">Supprimer un commentaire</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Réservé à l'auteur du commentaire.</p>

<span id="example-requests-DELETEapi-posts-comments--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost/api/posts/comments/88" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/posts/comments/88"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/posts/comments/88';
$response = $client-&gt;delete(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-DELETEapi-posts-comments--id-">
            <blockquote>
            <p>Example response (200, Succès (corps vide)):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{}</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Pas l&#039;auteur):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;This action is unauthorized.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Commentaire introuvable):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Not Found&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-posts-comments--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-posts-comments--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-posts-comments--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-posts-comments--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-posts-comments--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-posts-comments--id-" data-method="DELETE"
      data-path="api/posts/comments/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-posts-comments--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-posts-comments--id-"
                    onclick="tryItOut('DELETEapi-posts-comments--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-posts-comments--id-"
                    onclick="cancelTryOut('DELETEapi-posts-comments--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-posts-comments--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/posts/comments/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="DELETEapi-posts-comments--id-"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-posts-comments--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-posts-comments--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="DELETEapi-posts-comments--id-"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="DELETEapi-posts-comments--id-"
               value="88"
               data-component="url">
    <br>
<p>Identifiant du commentaire. Example: <code>88</code></p>
            </div>
                    </form>

                <h1 id="abonnements-et-blocage">Abonnements et blocage</h1>

    

                                <h2 id="abonnements-et-blocage-POSTapi-users--userId--subscribe">Suivre</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Compte public : l'abonnement est immédiat (<code>approved</code>). Compte privé : une demande est créée (<code>pending</code>), à accepter par l'utilisateur. Il est notifié dans les deux cas.</p>

<span id="example-requests-POSTapi-users--userId--subscribe">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/users/27/subscribe" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/users/27/subscribe"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/users/27/subscribe';
$response = $client-&gt;post(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-POSTapi-users--userId--subscribe">
            <blockquote>
            <p>Example response (200, Compte public):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;id&quot;: 63,
    &quot;follower_id&quot;: 27,
    &quot;following_id&quot;: 12,
    &quot;status&quot;: &quot;approved&quot;,
    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (200, Compte privé):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;id&quot;: 63,
    &quot;follower_id&quot;: 12,
    &quot;following_id&quot;: 27,
    &quot;status&quot;: &quot;pending&quot;,
    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (400, Demande déjà faite):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;error&quot;: &quot;User subcription is already approved or is pending.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (400, Soi-même):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;error&quot;: &quot;Impossible to subscribe to yourself&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (400, Utilisateur bloqué par moi):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;error&quot;: &quot;Unblock the user before subscribing.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-users--userId--subscribe" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-users--userId--subscribe"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-users--userId--subscribe"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-users--userId--subscribe" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-users--userId--subscribe">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-users--userId--subscribe" data-method="POST"
      data-path="api/users/{userId}/subscribe"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-users--userId--subscribe', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-users--userId--subscribe"
                    onclick="tryItOut('POSTapi-users--userId--subscribe');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-users--userId--subscribe"
                    onclick="cancelTryOut('POSTapi-users--userId--subscribe');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-users--userId--subscribe"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/users/{userId}/subscribe</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-users--userId--subscribe"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-users--userId--subscribe"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-users--userId--subscribe"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="POSTapi-users--userId--subscribe"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>userId</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="userId"                data-endpoint="POSTapi-users--userId--subscribe"
               value="27"
               data-component="url">
    <br>
<p>Identifiant de l'autre utilisateur. Example: <code>27</code></p>
            </div>
                    </form>

                    <h2 id="abonnements-et-blocage-DELETEapi-users--userId--unsubscribe">Se désabonner</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-DELETEapi-users--userId--unsubscribe">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost/api/users/27/unsubscribe" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/users/27/unsubscribe"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/users/27/unsubscribe';
$response = $client-&gt;delete(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-DELETEapi-users--userId--unsubscribe">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">&quot;User unfollowed&quot;</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Pas abonné):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;error&quot;: &quot;Subscription not found.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-users--userId--unsubscribe" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-users--userId--unsubscribe"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-users--userId--unsubscribe"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-users--userId--unsubscribe" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-users--userId--unsubscribe">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-users--userId--unsubscribe" data-method="DELETE"
      data-path="api/users/{userId}/unsubscribe"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-users--userId--unsubscribe', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-users--userId--unsubscribe"
                    onclick="tryItOut('DELETEapi-users--userId--unsubscribe');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-users--userId--unsubscribe"
                    onclick="cancelTryOut('DELETEapi-users--userId--unsubscribe');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-users--userId--unsubscribe"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/users/{userId}/unsubscribe</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="DELETEapi-users--userId--unsubscribe"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-users--userId--unsubscribe"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-users--userId--unsubscribe"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="DELETEapi-users--userId--unsubscribe"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>userId</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="userId"                data-endpoint="DELETEapi-users--userId--unsubscribe"
               value="27"
               data-component="url">
    <br>
<p>Identifiant de l'autre utilisateur. Example: <code>27</code></p>
            </div>
                    </form>

                    <h2 id="abonnements-et-blocage-POSTapi-users--userId--accept-subscription-request">Accepter une demande</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>La demande de <code>userId</code> passe à <code>approved</code>.</p>

<span id="example-requests-POSTapi-users--userId--accept-subscription-request">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/users/27/accept-subscription-request" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/users/27/accept-subscription-request"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/users/27/accept-subscription-request';
$response = $client-&gt;post(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-POSTapi-users--userId--accept-subscription-request">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;id&quot;: 63,
    &quot;follower_id&quot;: 27,
    &quot;following_id&quot;: 12,
    &quot;status&quot;: &quot;approved&quot;,
    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Demande introuvable):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Not Found&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-users--userId--accept-subscription-request" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-users--userId--accept-subscription-request"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-users--userId--accept-subscription-request"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-users--userId--accept-subscription-request" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-users--userId--accept-subscription-request">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-users--userId--accept-subscription-request" data-method="POST"
      data-path="api/users/{userId}/accept-subscription-request"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-users--userId--accept-subscription-request', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-users--userId--accept-subscription-request"
                    onclick="tryItOut('POSTapi-users--userId--accept-subscription-request');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-users--userId--accept-subscription-request"
                    onclick="cancelTryOut('POSTapi-users--userId--accept-subscription-request');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-users--userId--accept-subscription-request"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/users/{userId}/accept-subscription-request</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-users--userId--accept-subscription-request"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-users--userId--accept-subscription-request"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-users--userId--accept-subscription-request"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="POSTapi-users--userId--accept-subscription-request"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>userId</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="userId"                data-endpoint="POSTapi-users--userId--accept-subscription-request"
               value="27"
               data-component="url">
    <br>
<p>Utilisateur qui a fait la demande. Example: <code>27</code></p>
            </div>
                    </form>

                    <h2 id="abonnements-et-blocage-DELETEapi-users--userId--decline-subscription-request">Refuser une demande</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-DELETEapi-users--userId--decline-subscription-request">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost/api/users/27/decline-subscription-request" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/users/27/decline-subscription-request"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/users/27/decline-subscription-request';
$response = $client-&gt;delete(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-DELETEapi-users--userId--decline-subscription-request">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">&quot;Subscription request declined&quot;</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Demande introuvable):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;error&quot;: &quot;Subscription request not found.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-users--userId--decline-subscription-request" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-users--userId--decline-subscription-request"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-users--userId--decline-subscription-request"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-users--userId--decline-subscription-request" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-users--userId--decline-subscription-request">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-users--userId--decline-subscription-request" data-method="DELETE"
      data-path="api/users/{userId}/decline-subscription-request"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-users--userId--decline-subscription-request', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-users--userId--decline-subscription-request"
                    onclick="tryItOut('DELETEapi-users--userId--decline-subscription-request');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-users--userId--decline-subscription-request"
                    onclick="cancelTryOut('DELETEapi-users--userId--decline-subscription-request');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-users--userId--decline-subscription-request"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/users/{userId}/decline-subscription-request</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="DELETEapi-users--userId--decline-subscription-request"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-users--userId--decline-subscription-request"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-users--userId--decline-subscription-request"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="DELETEapi-users--userId--decline-subscription-request"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>userId</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="userId"                data-endpoint="DELETEapi-users--userId--decline-subscription-request"
               value="27"
               data-component="url">
    <br>
<p>Utilisateur qui a fait la demande. Example: <code>27</code></p>
            </div>
                    </form>

                    <h2 id="abonnements-et-blocage-DELETEapi-users--userId--cancel-subscription-request">Annuler ma demande</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-DELETEapi-users--userId--cancel-subscription-request">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost/api/users/27/cancel-subscription-request" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/users/27/cancel-subscription-request"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/users/27/cancel-subscription-request';
$response = $client-&gt;delete(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-DELETEapi-users--userId--cancel-subscription-request">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">&quot;Subscription request canceled&quot;</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Demande introuvable):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Not Found&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-users--userId--cancel-subscription-request" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-users--userId--cancel-subscription-request"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-users--userId--cancel-subscription-request"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-users--userId--cancel-subscription-request" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-users--userId--cancel-subscription-request">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-users--userId--cancel-subscription-request" data-method="DELETE"
      data-path="api/users/{userId}/cancel-subscription-request"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-users--userId--cancel-subscription-request', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-users--userId--cancel-subscription-request"
                    onclick="tryItOut('DELETEapi-users--userId--cancel-subscription-request');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-users--userId--cancel-subscription-request"
                    onclick="cancelTryOut('DELETEapi-users--userId--cancel-subscription-request');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-users--userId--cancel-subscription-request"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/users/{userId}/cancel-subscription-request</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="DELETEapi-users--userId--cancel-subscription-request"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-users--userId--cancel-subscription-request"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-users--userId--cancel-subscription-request"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="DELETEapi-users--userId--cancel-subscription-request"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>userId</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="userId"                data-endpoint="DELETEapi-users--userId--cancel-subscription-request"
               value="27"
               data-component="url">
    <br>
<p>Identifiant de l'autre utilisateur. Example: <code>27</code></p>
            </div>
                    </form>

                    <h2 id="abonnements-et-blocage-POSTapi-users--userId--block">Bloquer un utilisateur</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Les deux utilisateurs ne voient plus le contenu l'un de l'autre ; l'abonnement de l'utilisateur bloqué est supprimé.</p>

<span id="example-requests-POSTapi-users--userId--block">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/users/27/block" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/users/27/block"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};


fetch(url, {
    method: "POST",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/users/27/block';
$response = $client-&gt;post(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-POSTapi-users--userId--block">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">&quot;User blocked successfully&quot;</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-users--userId--block" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-users--userId--block"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-users--userId--block"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-users--userId--block" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-users--userId--block">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-users--userId--block" data-method="POST"
      data-path="api/users/{userId}/block"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-users--userId--block', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-users--userId--block"
                    onclick="tryItOut('POSTapi-users--userId--block');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-users--userId--block"
                    onclick="cancelTryOut('POSTapi-users--userId--block');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-users--userId--block"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/users/{userId}/block</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-users--userId--block"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-users--userId--block"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-users--userId--block"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="POSTapi-users--userId--block"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>userId</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="userId"                data-endpoint="POSTapi-users--userId--block"
               value="27"
               data-component="url">
    <br>
<p>Identifiant de l'autre utilisateur. Example: <code>27</code></p>
            </div>
                    </form>

                    <h2 id="abonnements-et-blocage-DELETEapi-users--userId--unblock">Débloquer un utilisateur</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-DELETEapi-users--userId--unblock">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost/api/users/27/unblock" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/users/27/unblock"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/users/27/unblock';
$response = $client-&gt;delete(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-DELETEapi-users--userId--unblock">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">&quot;User unblocked successfully&quot;</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Blocage introuvable):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Not Found&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-users--userId--unblock" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-users--userId--unblock"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-users--userId--unblock"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-users--userId--unblock" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-users--userId--unblock">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-users--userId--unblock" data-method="DELETE"
      data-path="api/users/{userId}/unblock"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-users--userId--unblock', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-users--userId--unblock"
                    onclick="tryItOut('DELETEapi-users--userId--unblock');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-users--userId--unblock"
                    onclick="cancelTryOut('DELETEapi-users--userId--unblock');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-users--userId--unblock"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/users/{userId}/unblock</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="DELETEapi-users--userId--unblock"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-users--userId--unblock"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-users--userId--unblock"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="DELETEapi-users--userId--unblock"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>userId</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="userId"                data-endpoint="DELETEapi-users--userId--unblock"
               value="27"
               data-component="url">
    <br>
<p>Identifiant de l'autre utilisateur. Example: <code>27</code></p>
            </div>
                    </form>

                    <h2 id="abonnements-et-blocage-DELETEapi-remove-follower--userId-">Retirer un abonné</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-DELETEapi-remove-follower--userId-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request DELETE \
    "http://localhost/api/remove-follower/27" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/remove-follower/27"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};


fetch(url, {
    method: "DELETE",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/remove-follower/27';
$response = $client-&gt;delete(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-DELETEapi-remove-follower--userId-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">&quot;Followed removed&quot;</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Abonnement introuvable):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Not Found&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-DELETEapi-remove-follower--userId-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-DELETEapi-remove-follower--userId-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-DELETEapi-remove-follower--userId-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-DELETEapi-remove-follower--userId-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-DELETEapi-remove-follower--userId-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-DELETEapi-remove-follower--userId-" data-method="DELETE"
      data-path="api/remove-follower/{userId}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('DELETEapi-remove-follower--userId-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-DELETEapi-remove-follower--userId-"
                    onclick="tryItOut('DELETEapi-remove-follower--userId-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-DELETEapi-remove-follower--userId-"
                    onclick="cancelTryOut('DELETEapi-remove-follower--userId-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-DELETEapi-remove-follower--userId-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-red">DELETE</small>
            <b><code>api/remove-follower/{userId}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="DELETEapi-remove-follower--userId-"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="DELETEapi-remove-follower--userId-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="DELETEapi-remove-follower--userId-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="DELETEapi-remove-follower--userId-"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>userId</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="userId"                data-endpoint="DELETEapi-remove-follower--userId-"
               value="27"
               data-component="url">
    <br>
<p>Abonné à retirer. Example: <code>27</code></p>
            </div>
                    </form>

                <h1 id="recherche">Recherche</h1>

    

                                <h2 id="recherche-GETapi-search--q-">Rechercher</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Utilisateurs dont le pseudo ou l'e-mail contient <code>q</code> (10 max) et publications dont le titre, la description ou un tag contient <code>q</code>. Recherche insensible à la casse. Les publications non visibles sont exclues.</p>

<span id="example-requests-GETapi-search--q-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/search/velo" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/search/velo"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/search/velo';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-GETapi-search--q-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;users&quot;: [
        {
            &quot;id&quot;: 27,
            &quot;username&quot;: &quot;leo_velo&quot;,
            &quot;email&quot;: &quot;leo_velo@example.com&quot;,
            &quot;image&quot;: &quot;public/users/leo_velo.jpg&quot;,
            &quot;birthdate&quot;: &quot;1995-04-18&quot;,
            &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
            &quot;position&quot;: &quot;Lyon&quot;,
            &quot;is_private&quot;: false,
            &quot;badge_id&quot;: 2,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;badge&quot;: {
                &quot;id&quot;: 2,
                &quot;title&quot;: &quot;Bourgeon Actif&quot;,
                &quot;image&quot;: null,
                &quot;type&quot;: &quot;badge&quot;,
                &quot;point&quot;: 250,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
            }
        }
    ],
    &quot;posts&quot;: [
        {
            &quot;id&quot;: 105,
            &quot;category_id&quot;: 1,
            &quot;author_id&quot;: 12,
            &quot;title&quot;: &quot;Une semaine sans voiture&quot;,
            &quot;description&quot;: &quot;Je vais au travail &agrave; v&eacute;lo toute la semaine.&quot;,
            &quot;image&quot;: &quot;public/posts/105.jpg&quot;,
            &quot;position&quot;: &quot;Lyon&quot;,
            &quot;type&quot;: &quot;challenge&quot;,
            &quot;level&quot;: &quot;medium&quot;,
            &quot;start_date&quot;: &quot;2026-11-03&quot;,
            &quot;end_date&quot;: &quot;2026-11-09&quot;,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;user_post_participation&quot;: [
                {
                    &quot;id&quot;: 310,
                    &quot;participant_id&quot;: 12,
                    &quot;post_id&quot;: 105,
                    &quot;is_completed&quot;: false,
                    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                    &quot;users&quot;: {
                        &quot;id&quot;: 12,
                        &quot;username&quot;: &quot;camille_verte&quot;,
                        &quot;email&quot;: &quot;camille_verte@example.com&quot;,
                        &quot;image&quot;: &quot;public/users/camille_verte.jpg&quot;,
                        &quot;birthdate&quot;: &quot;1995-04-18&quot;,
                        &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
                        &quot;position&quot;: &quot;Lyon&quot;,
                        &quot;is_private&quot;: false,
                        &quot;badge_id&quot;: 2,
                        &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                        &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
                    }
                },
                {
                    &quot;id&quot;: 311,
                    &quot;participant_id&quot;: 27,
                    &quot;post_id&quot;: 105,
                    &quot;is_completed&quot;: false,
                    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                    &quot;users&quot;: {
                        &quot;id&quot;: 27,
                        &quot;username&quot;: &quot;leo_velo&quot;,
                        &quot;email&quot;: &quot;leo_velo@example.com&quot;,
                        &quot;image&quot;: &quot;public/users/leo_velo.jpg&quot;,
                        &quot;birthdate&quot;: &quot;1995-04-18&quot;,
                        &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
                        &quot;position&quot;: &quot;Lyon&quot;,
                        &quot;is_private&quot;: false,
                        &quot;badge_id&quot;: 2,
                        &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                        &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
                    }
                }
            ],
            &quot;category&quot;: {
                &quot;id&quot;: 1,
                &quot;title&quot;: &quot;Mobilit&eacute;&quot;,
                &quot;image&quot;: null,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
            },
            &quot;tags&quot;: [
                {
                    &quot;id&quot;: 4,
                    &quot;label&quot;: &quot;velo&quot;
                },
                {
                    &quot;id&quot;: 9,
                    &quot;label&quot;: &quot;mobilite-douce&quot;
                }
            ],
            &quot;like&quot;: [
                {
                    &quot;id&quot;: 540,
                    &quot;post_id&quot;: 105,
                    &quot;user_id&quot;: 27,
                    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
                }
            ],
            &quot;comment&quot;: [
                {
                    &quot;id&quot;: 88,
                    &quot;post_id&quot;: 105,
                    &quot;author_id&quot;: 27,
                    &quot;content&quot;: &quot;Je te rejoins !&quot;,
                    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                    &quot;users&quot;: {
                        &quot;id&quot;: 27,
                        &quot;username&quot;: &quot;leo_velo&quot;,
                        &quot;email&quot;: &quot;leo_velo@example.com&quot;,
                        &quot;image&quot;: &quot;public/users/leo_velo.jpg&quot;,
                        &quot;birthdate&quot;: &quot;1995-04-18&quot;,
                        &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
                        &quot;position&quot;: &quot;Lyon&quot;,
                        &quot;is_private&quot;: false,
                        &quot;badge_id&quot;: 2,
                        &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                        &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
                    }
                }
            ],
            &quot;user&quot;: {
                &quot;id&quot;: 12,
                &quot;username&quot;: &quot;camille_verte&quot;,
                &quot;email&quot;: &quot;camille_verte@example.com&quot;,
                &quot;image&quot;: &quot;public/users/camille_verte.jpg&quot;,
                &quot;birthdate&quot;: &quot;1995-04-18&quot;,
                &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
                &quot;position&quot;: &quot;Lyon&quot;,
                &quot;is_private&quot;: false,
                &quot;badge_id&quot;: 2,
                &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                &quot;badge&quot;: {
                    &quot;id&quot;: 2,
                    &quot;title&quot;: &quot;Bourgeon Actif&quot;,
                    &quot;image&quot;: null,
                    &quot;type&quot;: &quot;badge&quot;,
                    &quot;point&quot;: 250,
                    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
                    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
                }
            }
        }
    ]
}</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-search--q-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-search--q-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-search--q-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-search--q-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-search--q-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-search--q-" data-method="GET"
      data-path="api/search/{q}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-search--q-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-search--q-"
                    onclick="tryItOut('GETapi-search--q-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-search--q-"
                    onclick="cancelTryOut('GETapi-search--q-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-search--q-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/search/{q}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-search--q-"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-search--q-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-search--q-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="GETapi-search--q-"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>q</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="q"                data-endpoint="GETapi-search--q-"
               value="velo"
               data-component="url">
    <br>
<p>Texte recherché. Example: <code>velo</code></p>
            </div>
                    </form>

                <h1 id="gamification">Gamification</h1>

    

                                <h2 id="gamification-GETapi-users--userId--categories-points">Points par catégorie</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p><code>total_point</code> : cumul des points de la catégorie. <code>current_point</code> : points vers le prochain trophée (un trophée tous les 250).</p>

<span id="example-requests-GETapi-users--userId--categories-points">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/users/12/categories-points" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/users/12/categories-points"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/users/12/categories-points';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-GETapi-users--userId--categories-points">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">[
    {
        &quot;id&quot;: 20,
        &quot;user_id&quot;: 12,
        &quot;category_id&quot;: 1,
        &quot;current_point&quot;: 170,
        &quot;total_point&quot;: 420,
        &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
    }
]</code>
 </pre>
            <blockquote>
            <p>Example response (400, Compte privé non suivi):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;error&quot;: &quot;User private&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Utilisateur introuvable):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Not Found&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-users--userId--categories-points" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-users--userId--categories-points"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-users--userId--categories-points"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-users--userId--categories-points" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-users--userId--categories-points">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-users--userId--categories-points" data-method="GET"
      data-path="api/users/{userId}/categories-points"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-users--userId--categories-points', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-users--userId--categories-points"
                    onclick="tryItOut('GETapi-users--userId--categories-points');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-users--userId--categories-points"
                    onclick="cancelTryOut('GETapi-users--userId--categories-points');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-users--userId--categories-points"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/users/{userId}/categories-points</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-users--userId--categories-points"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-users--userId--categories-points"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-users--userId--categories-points"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="GETapi-users--userId--categories-points"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>userId</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="userId"                data-endpoint="GETapi-users--userId--categories-points"
               value="12"
               data-component="url">
    <br>
<p>Identifiant de l'utilisateur. Example: <code>12</code></p>
            </div>
                    </form>

                    <h2 id="gamification-GETapi-users--userId--categories-points--id-">Points dans une catégorie</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-users--userId--categories-points--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/users/12/categories-points/1" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/users/12/categories-points/1"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/users/12/categories-points/1';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-GETapi-users--userId--categories-points--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;id&quot;: 20,
    &quot;user_id&quot;: 12,
    &quot;category_id&quot;: 1,
    &quot;current_point&quot;: 170,
    &quot;total_point&quot;: 420,
    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (400, Compte privé non suivi):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;error&quot;: &quot;User private&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Aucun point dans la catégorie):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;error&quot;: &quot;User point category not found.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-users--userId--categories-points--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-users--userId--categories-points--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-users--userId--categories-points--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-users--userId--categories-points--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-users--userId--categories-points--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-users--userId--categories-points--id-" data-method="GET"
      data-path="api/users/{userId}/categories-points/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-users--userId--categories-points--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-users--userId--categories-points--id-"
                    onclick="tryItOut('GETapi-users--userId--categories-points--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-users--userId--categories-points--id-"
                    onclick="cancelTryOut('GETapi-users--userId--categories-points--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-users--userId--categories-points--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/users/{userId}/categories-points/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-users--userId--categories-points--id-"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-users--userId--categories-points--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-users--userId--categories-points--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="GETapi-users--userId--categories-points--id-"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>userId</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="userId"                data-endpoint="GETapi-users--userId--categories-points--id-"
               value="12"
               data-component="url">
    <br>
<p>Identifiant de l'utilisateur. Example: <code>12</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="GETapi-users--userId--categories-points--id-"
               value="1"
               data-component="url">
    <br>
<p>Identifiant de la catégorie. Example: <code>1</code></p>
            </div>
                    </form>

                    <h2 id="gamification-GETapi-users--userId--trophies">Trophées d&#039;un utilisateur</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Un trophée est gagné tous les 250 points dans une catégorie.</p>

<span id="example-requests-GETapi-users--userId--trophies">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/users/12/trophies" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/users/12/trophies"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/users/12/trophies';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-GETapi-users--userId--trophies">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">[
    {
        &quot;id&quot;: 3,
        &quot;user_id&quot;: 12,
        &quot;category_id&quot;: 1,
        &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
        &quot;categories&quot;: {
            &quot;id&quot;: 1,
            &quot;title&quot;: &quot;Mobilit&eacute;&quot;,
            &quot;image&quot;: null,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
        }
    }
]</code>
 </pre>
            <blockquote>
            <p>Example response (400, Compte privé non suivi):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;error&quot;: &quot;User private&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Utilisateur introuvable):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Not Found&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-users--userId--trophies" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-users--userId--trophies"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-users--userId--trophies"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-users--userId--trophies" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-users--userId--trophies">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-users--userId--trophies" data-method="GET"
      data-path="api/users/{userId}/trophies"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-users--userId--trophies', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-users--userId--trophies"
                    onclick="tryItOut('GETapi-users--userId--trophies');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-users--userId--trophies"
                    onclick="cancelTryOut('GETapi-users--userId--trophies');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-users--userId--trophies"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/users/{userId}/trophies</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-users--userId--trophies"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-users--userId--trophies"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-users--userId--trophies"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="GETapi-users--userId--trophies"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>userId</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="userId"                data-endpoint="GETapi-users--userId--trophies"
               value="12"
               data-component="url">
    <br>
<p>Identifiant de l'utilisateur. Example: <code>12</code></p>
            </div>
                    </form>

                    <h2 id="gamification-GETapi-users--userId--trophies--id-">Trophée d&#039;une catégorie</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-users--userId--trophies--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/users/12/trophies/1" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/users/12/trophies/1"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/users/12/trophies/1';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-GETapi-users--userId--trophies--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;id&quot;: 3,
    &quot;user_id&quot;: 12,
    &quot;category_id&quot;: 1,
    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
    &quot;categories&quot;: {
        &quot;id&quot;: 1,
        &quot;title&quot;: &quot;Mobilit&eacute;&quot;,
        &quot;image&quot;: null,
        &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
    }
}</code>
 </pre>
            <blockquote>
            <p>Example response (400, Compte privé non suivi):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;error&quot;: &quot;User private&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Aucun trophée):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;error&quot;: &quot;Trophy not found.&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-users--userId--trophies--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-users--userId--trophies--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-users--userId--trophies--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-users--userId--trophies--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-users--userId--trophies--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-users--userId--trophies--id-" data-method="GET"
      data-path="api/users/{userId}/trophies/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-users--userId--trophies--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-users--userId--trophies--id-"
                    onclick="tryItOut('GETapi-users--userId--trophies--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-users--userId--trophies--id-"
                    onclick="cancelTryOut('GETapi-users--userId--trophies--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-users--userId--trophies--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/users/{userId}/trophies/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-users--userId--trophies--id-"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-users--userId--trophies--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-users--userId--trophies--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="GETapi-users--userId--trophies--id-"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>userId</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="userId"                data-endpoint="GETapi-users--userId--trophies--id-"
               value="12"
               data-component="url">
    <br>
<p>Identifiant de l'utilisateur. Example: <code>12</code></p>
            </div>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="GETapi-users--userId--trophies--id-"
               value="1"
               data-component="url">
    <br>
<p>Identifiant de la catégorie. Example: <code>1</code></p>
            </div>
                    </form>

                <h1 id="categories">Catégories</h1>

    

                                <h2 id="categories-GETapi-categories">Liste des catégories</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-categories">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/categories" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/categories"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/categories';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-GETapi-categories">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">[
    {
        &quot;id&quot;: 1,
        &quot;title&quot;: &quot;Mobilit&eacute;&quot;,
        &quot;image&quot;: null,
        &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
    },
    {
        &quot;id&quot;: 2,
        &quot;title&quot;: &quot;Alimentation&quot;,
        &quot;image&quot;: null,
        &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
    }
]</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-categories" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-categories"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-categories"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-categories" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-categories">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-categories" data-method="GET"
      data-path="api/categories"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-categories', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-categories"
                    onclick="tryItOut('GETapi-categories');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-categories"
                    onclick="cancelTryOut('GETapi-categories');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-categories"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/categories</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-categories"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-categories"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-categories"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="GETapi-categories"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        </form>

                    <h2 id="categories-GETapi-categories--id-">Détail d&#039;une catégorie</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-categories--id-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/categories/1" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/categories/1"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/categories/1';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-GETapi-categories--id-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;id&quot;: 1,
    &quot;title&quot;: &quot;Mobilit&eacute;&quot;,
    &quot;image&quot;: null,
    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Catégorie introuvable):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Not Found&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-categories--id-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-categories--id-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-categories--id-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-categories--id-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-categories--id-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-categories--id-" data-method="GET"
      data-path="api/categories/{id}"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-categories--id-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-categories--id-"
                    onclick="tryItOut('GETapi-categories--id-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-categories--id-"
                    onclick="cancelTryOut('GETapi-categories--id-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-categories--id-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/categories/{id}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-categories--id-"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-categories--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-categories--id-"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="GETapi-categories--id-"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>id</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="id"                data-endpoint="GETapi-categories--id-"
               value="1"
               data-component="url">
    <br>
<p>Identifiant. Example: <code>1</code></p>
            </div>
                    </form>

                <h1 id="tags">Tags</h1>

    

                                <h2 id="tags-GETapi-tags">Liste des tags</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>



<span id="example-requests-GETapi-tags">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/tags" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/tags"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/tags';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-GETapi-tags">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">[
    {
        &quot;id&quot;: 4,
        &quot;label&quot;: &quot;velo&quot;,
        &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
    },
    {
        &quot;id&quot;: 9,
        &quot;label&quot;: &quot;mobilite-douce&quot;,
        &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
        &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
    }
]</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-tags" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-tags"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-tags"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-tags" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-tags">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-tags" data-method="GET"
      data-path="api/tags"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-tags', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-tags"
                    onclick="tryItOut('GETapi-tags');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-tags"
                    onclick="cancelTryOut('GETapi-tags');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-tags"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/tags</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-tags"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-tags"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-tags"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="GETapi-tags"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        </form>

                    <h2 id="tags-POSTapi-tags">Créer un tag</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Un libellé déjà utilisé renvoie le tag existant.</p>

<span id="example-requests-POSTapi-tags">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/tags" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}" \
    --data "{
    \"tag\": \"compost\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/tags"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};

let body = {
    "tag": "compost"
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/tags';
$response = $client-&gt;post(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
        'json' =&gt; [
            'tag' =&gt; 'compost',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-POSTapi-tags">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;id&quot;: 15,
    &quot;label&quot;: &quot;compost&quot;,
    &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
    &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Données invalides):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;The content field is required.&quot;,
    &quot;errors&quot;: {
        &quot;content&quot;: [
            &quot;The content field is required.&quot;
        ]
    }
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-tags" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-tags"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-tags"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-tags" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-tags">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-tags" data-method="POST"
      data-path="api/tags"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-tags', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-tags"
                    onclick="tryItOut('POSTapi-tags');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-tags"
                    onclick="cancelTryOut('POSTapi-tags');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-tags"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/tags</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-tags"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-tags"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-tags"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="POSTapi-tags"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>tag</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="tag"                data-endpoint="POSTapi-tags"
               value="compost"
               data-component="body">
    <br>
<p>Libellé. Example: <code>compost</code></p>
        </div>
        </form>

                <h1 id="notifications">Notifications</h1>

    

                                <h2 id="notifications-GETapi-me-notifications">Mes notifications</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Likes, commentaires et demandes d'abonnement reçus. <code>title</code> est le texte prêt à afficher ; <code>notification.read_at</code> vaut null si elle n'a pas été lue.</p>

<span id="example-requests-GETapi-me-notifications">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/me/notifications" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/me/notifications"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/me/notifications';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-GETapi-me-notifications">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">[
    {
        &quot;user&quot;: {
            &quot;id&quot;: 27,
            &quot;username&quot;: &quot;leo_velo&quot;,
            &quot;email&quot;: &quot;leo_velo@example.com&quot;,
            &quot;image&quot;: &quot;public/users/leo_velo.jpg&quot;,
            &quot;birthdate&quot;: &quot;1995-04-18&quot;,
            &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
            &quot;position&quot;: &quot;Lyon&quot;,
            &quot;is_private&quot;: false,
            &quot;badge_id&quot;: 2,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
        },
        &quot;post&quot;: {
            &quot;id&quot;: 105,
            &quot;category_id&quot;: 1,
            &quot;author_id&quot;: 12,
            &quot;title&quot;: &quot;Une semaine sans voiture&quot;,
            &quot;description&quot;: &quot;Je vais au travail &agrave; v&eacute;lo toute la semaine.&quot;,
            &quot;image&quot;: &quot;public/posts/105.jpg&quot;,
            &quot;position&quot;: &quot;Lyon&quot;,
            &quot;type&quot;: &quot;challenge&quot;,
            &quot;level&quot;: &quot;medium&quot;,
            &quot;start_date&quot;: &quot;2026-11-03&quot;,
            &quot;end_date&quot;: &quot;2026-11-09&quot;,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
        },
        &quot;title&quot;: &quot;leo_velo a lik&eacute; votre publication !&quot;,
        &quot;notification&quot;: {
            &quot;id&quot;: &quot;9b2f6a1e-3c4d-4e5f-8a7b-1c2d3e4f5a6b&quot;,
            &quot;type&quot;: &quot;App\\Notifications\\PostLiked&quot;,
            &quot;notifiable_type&quot;: &quot;App\\Models\\User&quot;,
            &quot;notifiable_id&quot;: 12,
            &quot;data&quot;: {
                &quot;like_id&quot;: 540
            },
            &quot;read_at&quot;: null,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
        }
    },
    {
        &quot;comment&quot;: {
            &quot;id&quot;: 88,
            &quot;post_id&quot;: 105,
            &quot;author_id&quot;: 27,
            &quot;content&quot;: &quot;Je te rejoins !&quot;,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
        },
        &quot;user&quot;: {
            &quot;id&quot;: 27,
            &quot;username&quot;: &quot;leo_velo&quot;,
            &quot;email&quot;: &quot;leo_velo@example.com&quot;,
            &quot;image&quot;: &quot;public/users/leo_velo.jpg&quot;,
            &quot;birthdate&quot;: &quot;1995-04-18&quot;,
            &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
            &quot;position&quot;: &quot;Lyon&quot;,
            &quot;is_private&quot;: false,
            &quot;badge_id&quot;: 2,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
        },
        &quot;post&quot;: {
            &quot;id&quot;: 105,
            &quot;category_id&quot;: 1,
            &quot;author_id&quot;: 12,
            &quot;title&quot;: &quot;Une semaine sans voiture&quot;,
            &quot;description&quot;: &quot;Je vais au travail &agrave; v&eacute;lo toute la semaine.&quot;,
            &quot;image&quot;: &quot;public/posts/105.jpg&quot;,
            &quot;position&quot;: &quot;Lyon&quot;,
            &quot;type&quot;: &quot;challenge&quot;,
            &quot;level&quot;: &quot;medium&quot;,
            &quot;start_date&quot;: &quot;2026-11-03&quot;,
            &quot;end_date&quot;: &quot;2026-11-09&quot;,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
        },
        &quot;title&quot;: &quot;leo_velo a comment&eacute; votre publication !&quot;,
        &quot;notification&quot;: {
            &quot;id&quot;: &quot;9b2f6a1e-3c4d-4e5f-8a7b-1c2d3e4f5a6b&quot;,
            &quot;type&quot;: &quot;App\\Notifications\\PostCommented&quot;,
            &quot;notifiable_type&quot;: &quot;App\\Models\\User&quot;,
            &quot;notifiable_id&quot;: 12,
            &quot;data&quot;: {
                &quot;comment_id&quot;: 88
            },
            &quot;read_at&quot;: null,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
        }
    },
    {
        &quot;subscription&quot;: {
            &quot;id&quot;: 63,
            &quot;follower_id&quot;: 27,
            &quot;following_id&quot;: 12,
            &quot;status&quot;: &quot;pending&quot;,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
        },
        &quot;user&quot;: {
            &quot;id&quot;: 27,
            &quot;username&quot;: &quot;leo_velo&quot;,
            &quot;email&quot;: &quot;leo_velo@example.com&quot;,
            &quot;image&quot;: &quot;public/users/leo_velo.jpg&quot;,
            &quot;birthdate&quot;: &quot;1995-04-18&quot;,
            &quot;biography&quot;: &quot;Z&eacute;ro d&eacute;chet depuis 2020.&quot;,
            &quot;position&quot;: &quot;Lyon&quot;,
            &quot;is_private&quot;: false,
            &quot;badge_id&quot;: 2,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
        },
        &quot;title&quot;: &quot;leo_velo a demand&eacute; &agrave; vous suivre !&quot;,
        &quot;notification&quot;: {
            &quot;id&quot;: &quot;9b2f6a1e-3c4d-4e5f-8a7b-1c2d3e4f5a6b&quot;,
            &quot;type&quot;: &quot;App\\Notifications\\UserSubscribed&quot;,
            &quot;notifiable_type&quot;: &quot;App\\Models\\User&quot;,
            &quot;notifiable_id&quot;: 12,
            &quot;data&quot;: {
                &quot;subscription_id&quot;: 63
            },
            &quot;read_at&quot;: null,
            &quot;created_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;,
            &quot;updated_at&quot;: &quot;2026-11-02T09:15:00.000000Z&quot;
        }
    }
]</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-me-notifications" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-me-notifications"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-me-notifications"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-me-notifications" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-me-notifications">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-me-notifications" data-method="GET"
      data-path="api/me/notifications"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-me-notifications', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-me-notifications"
                    onclick="tryItOut('GETapi-me-notifications');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-me-notifications"
                    onclick="cancelTryOut('GETapi-me-notifications');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-me-notifications"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/me/notifications</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="GETapi-me-notifications"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="GETapi-me-notifications"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-me-notifications"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="GETapi-me-notifications"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        </form>

                <h1 id="signalement">Signalement</h1>

    

                                <h2 id="signalement-POSTapi-submit-report">Signaler une publication</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Envoie un e-mail à l'équipe de modération. Rien n'est enregistré.</p>

<span id="example-requests-POSTapi-submit-report">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/submit-report" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: application/json" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}" \
    --data "{
    \"ID\": 105,
    \"title\": \"Une semaine sans voiture\",
    \"authorID\": 12,
    \"result\": \"Contenu inapproprié\",
    \"content\": \"Propos insultants dans la description.\"
}"
</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/submit-report"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "application/json",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};

let body = {
    "ID": 105,
    "title": "Une semaine sans voiture",
    "authorID": 12,
    "result": "Contenu inapproprié",
    "content": "Propos insultants dans la description."
};

fetch(url, {
    method: "POST",
    headers,
    body: JSON.stringify(body),
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/submit-report';
$response = $client-&gt;post(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'application/json',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
        'json' =&gt; [
            'ID' =&gt; 105,
            'title' =&gt; 'Une semaine sans voiture',
            'authorID' =&gt; 12,
            'result' =&gt; 'Contenu inapproprié',
            'content' =&gt; 'Propos insultants dans la description.',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-POSTapi-submit-report">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Formulaire soumis avec succ&egrave;s&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Données invalides):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;The content field is required.&quot;,
    &quot;errors&quot;: {
        &quot;content&quot;: [
            &quot;The content field is required.&quot;
        ]
    }
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-submit-report" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-submit-report"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-submit-report"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-submit-report" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-submit-report">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-submit-report" data-method="POST"
      data-path="api/submit-report"
      data-authed="1"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-submit-report', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-submit-report"
                    onclick="tryItOut('POSTapi-submit-report');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-submit-report"
                    onclick="cancelTryOut('POSTapi-submit-report');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-submit-report"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/submit-report</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-submit-report"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-submit-report"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-submit-report"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="POSTapi-submit-report"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                                <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>ID</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="ID"                data-endpoint="POSTapi-submit-report"
               value="105"
               data-component="body">
    <br>
<p>Identifiant de la publication signalée. Example: <code>105</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>title</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="title"                data-endpoint="POSTapi-submit-report"
               value="Une semaine sans voiture"
               data-component="body">
    <br>
<p>Titre de la publication. Example: <code>Une semaine sans voiture</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>authorID</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="authorID"                data-endpoint="POSTapi-submit-report"
               value="12"
               data-component="body">
    <br>
<p>Identifiant de l'auteur de la publication. Example: <code>12</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>result</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="result"                data-endpoint="POSTapi-submit-report"
               value="Contenu inapproprié"
               data-component="body">
    <br>
<p>Motif du signalement. Example: <code>Contenu inapproprié</code></p>
        </div>
                <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>content</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
<i>optional</i> &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="content"                data-endpoint="POSTapi-submit-report"
               value="Propos insultants dans la description."
               data-component="body">
    <br>
<p>Précisions. Example: <code>Propos insultants dans la description.</code></p>
        </div>
        </form>

                <h1 id="images">Images</h1>

    

                                <h2 id="images-GETapi-image--path-">Lire une image</h2>

<p>
</p>

<p>Route <strong>publique</strong> (ni clé API ni jeton) pour afficher directement les images. <code>path</code> est la valeur du champ <code>image</code> d'un utilisateur ou d'une publication.</p>

<span id="example-requests-GETapi-image--path-">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request GET \
    --get "http://localhost/api/image/public/posts/105.jpg" \
    --header "Accept: image/*"</code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/image/public/posts/105.jpg"
);

const headers = {
    "Accept": "image/*",
};


fetch(url, {
    method: "GET",
    headers,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/image/public/posts/105.jpg';
$response = $client-&gt;get(
    $url,
    [
        'headers' =&gt; [
            'Accept' =&gt; 'image/*',
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-GETapi-image--path-">
            <blockquote>
            <p>Example response (200):</p>
        </blockquote>
                <pre>
<code>Binary data -  Le fichier image.</code>
 </pre>
            <blockquote>
            <p>Example response (404, Image introuvable):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Not Found&quot;
}</code>
 </pre>
    </span>
<span id="execution-results-GETapi-image--path-" hidden>
    <blockquote>Received response<span
                id="execution-response-status-GETapi-image--path-"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-GETapi-image--path-"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-GETapi-image--path-" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-GETapi-image--path-">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-GETapi-image--path-" data-method="GET"
      data-path="api/image/{path}"
      data-authed="0"
      data-hasfiles="0"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('GETapi-image--path-', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-GETapi-image--path-"
                    onclick="tryItOut('GETapi-image--path-');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-GETapi-image--path-"
                    onclick="cancelTryOut('GETapi-image--path-');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-GETapi-image--path-"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-green">GET</small>
            <b><code>api/image/{path}</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="GETapi-image--path-"
               value="image/*"
               data-component="header">
    <br>
<p>Example: <code>image/*</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>path</code></b>&nbsp;&nbsp;
<small>string</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="path"                data-endpoint="GETapi-image--path-"
               value="public/posts/105.jpg"
               data-component="url">
    <br>
<p>Chemin de l'image. Example: <code>public/posts/105.jpg</code></p>
            </div>
                    </form>

                    <h2 id="images-POSTapi-users--userId--uploadImage">Photo de profil</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Remplace l'image précédente. Réservé à l'utilisateur lui-même.</p>

<span id="example-requests-POSTapi-users--userId--uploadImage">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/users/12/uploadImage" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: multipart/form-data" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}" \
    --form "image=@/tmp/image.png" </code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/users/12/uploadImage"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "multipart/form-data",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};

const body = new FormData();
body.append('image', document.querySelector('input[name="image"]').files[0]);

fetch(url, {
    method: "POST",
    headers,
    body,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/users/12/uploadImage';
$response = $client-&gt;post(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'multipart/form-data',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
        'multipart' =&gt; [
            [
                'name' =&gt; 'image',
                'contents' =&gt; fopen('/tmp/image.png', 'r')
            ],
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-POSTapi-users--userId--uploadImage">
            <blockquote>
            <p>Example response (200, Succès (corps vide)):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{}</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Pas soi-même):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;This action is unauthorized.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Utilisateur introuvable):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Not Found&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Données invalides):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;The content field is required.&quot;,
    &quot;errors&quot;: {
        &quot;content&quot;: [
            &quot;The content field is required.&quot;
        ]
    }
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-users--userId--uploadImage" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-users--userId--uploadImage"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-users--userId--uploadImage"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-users--userId--uploadImage" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-users--userId--uploadImage">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-users--userId--uploadImage" data-method="POST"
      data-path="api/users/{userId}/uploadImage"
      data-authed="1"
      data-hasfiles="1"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-users--userId--uploadImage', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-users--userId--uploadImage"
                    onclick="tryItOut('POSTapi-users--userId--uploadImage');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-users--userId--uploadImage"
                    onclick="cancelTryOut('POSTapi-users--userId--uploadImage');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-users--userId--uploadImage"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/users/{userId}/uploadImage</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-users--userId--uploadImage"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-users--userId--uploadImage"
               value="multipart/form-data"
               data-component="header">
    <br>
<p>Example: <code>multipart/form-data</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-users--userId--uploadImage"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="POSTapi-users--userId--uploadImage"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>userId</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="userId"                data-endpoint="POSTapi-users--userId--uploadImage"
               value="12"
               data-component="url">
    <br>
<p>Identifiant de l'utilisateur. Example: <code>12</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>image</code></b>&nbsp;&nbsp;
<small>file</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="file" style="display: none"
                              name="image"                data-endpoint="POSTapi-users--userId--uploadImage"
               value=""
               data-component="body">
    <br>
<p>Image jpg, jpeg, png ou gif, 2 Mo max. Example: <code>/tmp/image.png</code></p>
        </div>
        </form>

                    <h2 id="images-POSTapi-posts--postId--uploadImage">Image d&#039;une publication</h2>

<p>
<small class="badge badge-darkred">requires authentication</small>
</p>

<p>Remplace l'image précédente. Réservé à l'auteur de la publication.</p>

<span id="example-requests-POSTapi-posts--postId--uploadImage">
<blockquote>Example request:</blockquote>


<div class="bash-example">
    <pre><code class="language-bash">curl --request POST \
    "http://localhost/api/posts/105/uploadImage" \
    --header "Authorization: Bearer {ACCESS_TOKEN}" \
    --header "Content-Type: multipart/form-data" \
    --header "Accept: application/json" \
    --header "X-API-KEY: {API_KEY}" \
    --form "image=@/tmp/image.png" </code></pre></div>


<div class="javascript-example">
    <pre><code class="language-javascript">const url = new URL(
    "http://localhost/api/posts/105/uploadImage"
);

const headers = {
    "Authorization": "Bearer {ACCESS_TOKEN}",
    "Content-Type": "multipart/form-data",
    "Accept": "application/json",
    "X-API-KEY": "{API_KEY}",
};

const body = new FormData();
body.append('image', document.querySelector('input[name="image"]').files[0]);

fetch(url, {
    method: "POST",
    headers,
    body,
}).then(response =&gt; response.json());</code></pre></div>


<div class="php-example">
    <pre><code class="language-php">$client = new \GuzzleHttp\Client();
$url = 'http://localhost/api/posts/105/uploadImage';
$response = $client-&gt;post(
    $url,
    [
        'headers' =&gt; [
            'Authorization' =&gt; 'Bearer {ACCESS_TOKEN}',
            'Content-Type' =&gt; 'multipart/form-data',
            'Accept' =&gt; 'application/json',
            'X-API-KEY' =&gt; '{API_KEY}',
        ],
        'multipart' =&gt; [
            [
                'name' =&gt; 'image',
                'contents' =&gt; fopen('/tmp/image.png', 'r')
            ],
        ],
    ]
);
$body = $response-&gt;getBody();
print_r(json_decode((string) $body));</code></pre></div>

</span>

<span id="example-responses-POSTapi-posts--postId--uploadImage">
            <blockquote>
            <p>Example response (200, Succès (corps vide)):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{}</code>
 </pre>
            <blockquote>
            <p>Example response (401, Jeton absent ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Unauthenticated.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Pas l&#039;auteur):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;This action is unauthorized.&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (403, Clé X-API-KEY absente ou invalide):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Access denied&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (404, Publication introuvable):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;Not Found&quot;
}</code>
 </pre>
            <blockquote>
            <p>Example response (422, Données invalides):</p>
        </blockquote>
                <pre>

<code class="language-json" style="max-height: 300px;">{
    &quot;message&quot;: &quot;The content field is required.&quot;,
    &quot;errors&quot;: {
        &quot;content&quot;: [
            &quot;The content field is required.&quot;
        ]
    }
}</code>
 </pre>
    </span>
<span id="execution-results-POSTapi-posts--postId--uploadImage" hidden>
    <blockquote>Received response<span
                id="execution-response-status-POSTapi-posts--postId--uploadImage"></span>:
    </blockquote>
    <pre class="json"><code id="execution-response-content-POSTapi-posts--postId--uploadImage"
      data-empty-response-text="<Empty response>" style="max-height: 400px;"></code></pre>
</span>
<span id="execution-error-POSTapi-posts--postId--uploadImage" hidden>
    <blockquote>Request failed with error:</blockquote>
    <pre><code id="execution-error-message-POSTapi-posts--postId--uploadImage">

Tip: Check that you&#039;re properly connected to the network.
If you&#039;re a maintainer of ths API, verify that your API is running and you&#039;ve enabled CORS.
You can check the Dev Tools console for debugging information.</code></pre>
</span>
<form id="form-POSTapi-posts--postId--uploadImage" data-method="POST"
      data-path="api/posts/{postId}/uploadImage"
      data-authed="1"
      data-hasfiles="1"
      data-isarraybody="0"
      autocomplete="off"
      onsubmit="event.preventDefault(); executeTryOut('POSTapi-posts--postId--uploadImage', this);">
    <h3>
        Request&nbsp;&nbsp;&nbsp;
                    <button type="button"
                    style="background-color: #8fbcd4; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-tryout-POSTapi-posts--postId--uploadImage"
                    onclick="tryItOut('POSTapi-posts--postId--uploadImage');">Try it out ⚡
            </button>
            <button type="button"
                    style="background-color: #c97a7e; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-canceltryout-POSTapi-posts--postId--uploadImage"
                    onclick="cancelTryOut('POSTapi-posts--postId--uploadImage');" hidden>Cancel 🛑
            </button>&nbsp;&nbsp;
            <button type="submit"
                    style="background-color: #6ac174; padding: 5px 10px; border-radius: 5px; border-width: thin;"
                    id="btn-executetryout-POSTapi-posts--postId--uploadImage"
                    data-initial-text="Send Request 💥"
                    data-loading-text="⏱ Sending..."
                    hidden>Send Request 💥
            </button>
            </h3>
            <p>
            <small class="badge badge-black">POST</small>
            <b><code>api/posts/{postId}/uploadImage</code></b>
        </p>
                <h4 class="fancy-heading-panel"><b>Headers</b></h4>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Authorization</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Authorization" class="auth-value"               data-endpoint="POSTapi-posts--postId--uploadImage"
               value="Bearer {ACCESS_TOKEN}"
               data-component="header">
    <br>
<p>Example: <code>Bearer {ACCESS_TOKEN}</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Content-Type</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Content-Type"                data-endpoint="POSTapi-posts--postId--uploadImage"
               value="multipart/form-data"
               data-component="header">
    <br>
<p>Example: <code>multipart/form-data</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>Accept</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="Accept"                data-endpoint="POSTapi-posts--postId--uploadImage"
               value="application/json"
               data-component="header">
    <br>
<p>Example: <code>application/json</code></p>
            </div>
                                <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>X-API-KEY</code></b>&nbsp;&nbsp;
&nbsp;
 &nbsp;
 &nbsp;
                <input type="text" style="display: none"
                              name="X-API-KEY"                data-endpoint="POSTapi-posts--postId--uploadImage"
               value="{API_KEY}"
               data-component="header">
    <br>
<p>Example: <code>{API_KEY}</code></p>
            </div>
                        <h4 class="fancy-heading-panel"><b>URL Parameters</b></h4>
                    <div style="padding-left: 28px; clear: unset;">
                <b style="line-height: 2;"><code>postId</code></b>&nbsp;&nbsp;
<small>integer</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="number" style="display: none"
               step="any"               name="postId"                data-endpoint="POSTapi-posts--postId--uploadImage"
               value="105"
               data-component="url">
    <br>
<p>Identifiant de la publication. Example: <code>105</code></p>
            </div>
                            <h4 class="fancy-heading-panel"><b>Body Parameters</b></h4>
        <div style=" padding-left: 28px;  clear: unset;">
            <b style="line-height: 2;"><code>image</code></b>&nbsp;&nbsp;
<small>file</small>&nbsp;
 &nbsp;
 &nbsp;
                <input type="file" style="display: none"
                              name="image"                data-endpoint="POSTapi-posts--postId--uploadImage"
               value=""
               data-component="body">
    <br>
<p>Image jpg, jpeg, png ou gif, 2 Mo max. Example: <code>/tmp/image.png</code></p>
        </div>
        </form>

            

        
    </div>
    <div class="dark-box">
                    <div class="lang-selector">
                                                        <button type="button" class="lang-button" data-language-name="bash">bash</button>
                                                        <button type="button" class="lang-button" data-language-name="javascript">javascript</button>
                                                        <button type="button" class="lang-button" data-language-name="php">php</button>
                            </div>
            </div>
</div>
</body>
</html>
