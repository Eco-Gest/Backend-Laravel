#!/usr/bin/env bash
# Quality gate PHP — docs/claude-tasks/quality-gate.md
# Lancé par `composer quality` dans le conteneur app (hook pre-push) ou en CI. Tous les contrôles portent
# sur tout le code.
#
# Variable : COVERAGE_MIN (défaut 85), couverture minimale des lignes de app/.
set -euo pipefail

cd "$(dirname "$0")/.."

COVERAGE_MIN="${COVERAGE_MIN:-85}"
PHP_PATHS=(app bootstrap/app.php config database routes tests)
CODE_PATHS=(app database routes)

step() { echo "▶ $*"; }

# Cache de découverte des paquets : évite qu'un paquet de développement absent fasse échouer artisan
rm -f bootstrap/cache/packages.php bootstrap/cache/services.php
php artisan package:discover --quiet

step "1/9 Composer"
composer validate --strict

step "2/9 Style (Pint)"
vendor/bin/pint --test "${PHP_PATHS[@]}"

step "3/9 Analyse statique (Larastan)"
vendor/bin/phpstan analyse --no-progress --memory-limit=1G

step "4/9 Code smells (PHPMD)"
vendor/bin/phpmd analyze --format=text --ruleset=phpmd.xml --no-progress "${CODE_PATHS[@]}"

step "5/9 Dépendances vulnérables"
composer audit --locked

step "6/9 Failles dans le code (Psalm taint + règles de sécurité PHPStan de l'étape 3)"
vendor/bin/psalm --taint-analysis --no-cache --no-progress

step "7/9 Secrets : Gitleaks, lancé hors conteneur par le hook pre-push et la CI"

step "8/9 Tests et couverture"
php artisan test --coverage --min="$COVERAGE_MIN"

step "9/9 Contrat d'API à jour"
php artisan scribe:generate --force
php docs/api/build.php
git diff --exit-code -- docs/api

echo "✔ Quality gate OK"
