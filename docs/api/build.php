<?php

declare(strict_types=1);

/**
 * Post-traitement de la spec OpenAPI générée par Scribe.
 *
 * Scribe ne gère qu'un seul schéma d'authentification (le jeton Bearer) et ne sait pas
 * déclarer la clé applicative X-API-KEY comme schéma de sécurité. Ce script :
 *  - remplace le paramètre header X-API-KEY de chaque route par un schéma de sécurité `apiKey` ;
 *  - applique `bearerAuth` + `apiKey` par défaut, `apiKey` seul aux routes publiques
 *    (connexion, inscription, mot de passe oublié), et aucune sécurité à la lecture d'images ;
 *  - retire les `enum: []` vides produits par Scribe (invalides en OpenAPI) ;
 *  - copie la spec et la collection Postman dans docs/api/ pour qu'elles soient versionnées.
 *
 * Usage (après `php artisan scribe:generate`) : php docs/api/build.php
 */

require __DIR__ . '/../../vendor/autoload.php';

use Symfony\Component\Yaml\Yaml;

$root = dirname(__DIR__, 2);
$spec = Yaml::parseFile("$root/storage/app/scribe/openapi.yaml");

$spec['components']['securitySchemes'] = [
    'bearerAuth' => [
        'type' => 'http',
        'scheme' => 'bearer',
        'description' => "Jeton utilisateur Laravel Sanctum, obtenu via `POST /api/login` ou `POST /api/register` (champ `access_token`).",
    ],
    'apiKey' => [
        'type' => 'apiKey',
        'in' => 'header',
        'name' => 'X-API-KEY',
        'description' => "Clé applicative fournie aux clients officiels. Obligatoire sur toutes les routes `/api` sauf la lecture d'images.",
    ],
];
$spec['security'] = [['bearerAuth' => [], 'apiKey' => []]];

$spec['servers'] = [
    ['url' => 'http://localhost:8080', 'description' => 'Environnement local (docker compose)'],
];

$tagDescriptions = [
    'Authentification' => 'Inscription, connexion et gestion du mot de passe.',
    'Profil' => "Profil de l'utilisateur connecté.",
    'Utilisateurs' => 'Profils et historiques des autres utilisateurs (soumis aux comptes privés et au blocage).',
    'Publications' => 'Actions (gestes réalisés) et défis (engagements sur une période).',
    'Participations' => 'Rejoindre, terminer ou quitter un défi.',
    'Likes' => 'Likes des publications.',
    'Commentaires' => 'Commentaires des publications.',
    'Abonnements et blocage' => 'Demandes d\'abonnement, abonnés et blocage entre utilisateurs.',
    'Recherche' => 'Recherche d\'utilisateurs et de publications.',
    'Gamification' => 'Points par catégorie et trophées (un trophée tous les 250 points dans une catégorie).',
    'Catégories' => 'Domaines écologiques des publications.',
    'Tags' => 'Mots-clés des publications.',
    'Notifications' => "Notifications reçues par l'utilisateur connecté.",
    'Signalement' => 'Signalement de contenu à la modération.',
    'Images' => 'Envoi et lecture des images (profils et publications).',
];
foreach ($spec['tags'] ?? [] as $i => $tag) {
    if (isset($tagDescriptions[$tag['name']])) {
        $spec['tags'][$i]['description'] = $tagDescriptions[$tag['name']];
    }
}

// Réponses sans corps (`@response 200 {}`) : Scribe produit `properties: []`, invalide en OpenAPI
$fixEmptyObjects = function (&$node) use (&$fixEmptyObjects): void {
    if (!is_array($node)) {
        return;
    }
    if (($node['type'] ?? null) === 'object' && array_key_exists('properties', $node) && $node['properties'] === []) {
        unset($node['properties']);
        if (array_key_exists('example', $node) && $node['example'] === []) {
            $node['example'] = new \stdClass();
        }
    }
    foreach ($node as &$child) {
        $fixEmptyObjects($child);
    }
};
$fixEmptyObjects($spec['paths']);

$removeEmptyEnums = function (&$node) use (&$removeEmptyEnums): void {
    if (!is_array($node)) {
        return;
    }
    if (array_key_exists('enum', $node) && $node['enum'] === []) {
        unset($node['enum']);
    }
    foreach ($node as &$child) {
        $removeEmptyEnums($child);
    }
};

foreach ($spec['paths'] as $path => &$operations) {
    foreach ($operations as $method => &$operation) {
        if (!is_array($operation) || !isset($operation['responses'])) {
            continue;
        }

        $hadApiKey = false;
        $operation['parameters'] = array_values(array_filter(
            $operation['parameters'] ?? [],
            function ($param) use (&$hadApiKey) {
                if (($param['in'] ?? null) === 'header' && ($param['name'] ?? null) === 'X-API-KEY') {
                    $hadApiKey = true;
                    return false;
                }
                return true;
            },
        ));
        if ($operation['parameters'] === []) {
            unset($operation['parameters']);
        }

        // Scribe met `security: []` sur les routes @unauthenticated
        if (array_key_exists('security', $operation) && $operation['security'] === []) {
            $operation['security'] = $hadApiKey ? [['apiKey' => []]] : [];
        }

        $removeEmptyEnums($operation);
    }
}
unset($operations, $operation);

$yaml = Yaml::dump($spec, 20, 2, Yaml::DUMP_EMPTY_ARRAY_AS_SEQUENCE | Yaml::DUMP_OBJECT_AS_MAP | Yaml::DUMP_MULTI_LINE_LITERAL_BLOCK);
file_put_contents("$root/docs/api/openapi.yaml", $yaml);
// Scribe génère un identifiant Postman aléatoire à chaque fois : on le fixe pour que le contrat
// ne change que si le code change (contrôle 9 de la quality gate)
$collection = json_decode((string) file_get_contents("$root/storage/app/scribe/collection.json"), true, 512, JSON_THROW_ON_ERROR);
$collection['info']['_postman_id'] = '5c0e3a52-2f1d-4d8b-9b6e-ec09e5a71001';
file_put_contents(
    "$root/docs/api/postman_collection.json",
    json_encode($collection, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) . "\n",
);

// Scribe met un nom de fichier temporaire aléatoire (/tmp/phpXXXXXX) dans l'exemple d'envoi d'image
// de la page HTML : on le remplace par un nom fixe pour que la régénération soit reproductible.
$bladePath = "$root/resources/views/scribe/index.blade.php";
if (is_file($bladePath)) {
    $blade = (string) file_get_contents($bladePath);
    file_put_contents($bladePath, (string) preg_replace('#/tmp/php[A-Za-z0-9]+#', '/tmp/image.png', $blade));
}

echo "docs/api/openapi.yaml et docs/api/postman_collection.json mis à jour.\n";
