#!/bin/sh
set -eu
STAMP=$(date -u +%Y%m%dT%H%M%SZ)
DEST="${BACKUP_DIR:-./backups}"
mkdir -p "$DEST"
docker compose exec -T db sh -c 'pg_dump -U "$POSTGRES_USER" "$POSTGRES_DB"' | gzip > "$DEST/db-$STAMP.sql.gz"
find "$DEST" -type f -name 'db-*.sql.gz' -mtime +"${RETENTION_DAYS:-14}" -delete
echo "Database backup created: $DEST/db-$STAMP.sql.gz"
