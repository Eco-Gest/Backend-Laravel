#!/usr/bin/env bash
# Sauvegarde la base PostgreSQL avant un déploiement (docs/pipeline/pipeline.md). Lancé sur le VPS par
# le pipeline ; lit la connexion dans .env. Échoue sans laisser de fichier incomplet.
set -euo pipefail

cd "$(dirname "$0")/.."

BACKUP_DIR="../backups"
KEPT_BACKUPS=10
# pg_dump accepte un serveur plus ancien que lui, mais pas plus récent
POSTGRES_IMAGE="postgres:18-alpine"

umask 077
mkdir -p "$BACKUP_DIR"
file="$BACKUP_DIR/ecogest-$(date +%Y%m%d-%H%M%S).dump"
trap 'rm -f "$file.tmp"' EXIT

docker run --rm --env-file .env --add-host host.docker.internal:host-gateway "$POSTGRES_IMAGE" \
  sh -c 'PGPASSWORD="$DB_PASSWORD" pg_dump --format=custom --no-owner --host="$DB_HOST" --port="$DB_PORT" --username="$DB_USERNAME" "$DB_DATABASE"' \
  > "$file.tmp"
mv "$file.tmp" "$file"
echo "Base sauvegardée : $(basename "$file") ($(du -h "$file" | cut -f1))"

# Supprime les plus anciennes sauvegardes
find "$BACKUP_DIR" -name 'ecogest-*.dump' | sort -r | tail -n "+$((KEPT_BACKUPS + 1))" | xargs -r rm --
