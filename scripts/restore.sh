#!/bin/sh
set -eu
if [ "$#" -ne 1 ]; then echo "Usage: $0 backups/db-YYYYMMDDTHHMMSSZ.sql.gz"; exit 2; fi
echo "WARNING: this overwrites the current database."
read -r -p "Type RESTORE to continue: " CONFIRM
[ "$CONFIRM" = "RESTORE" ] || exit 1
gunzip -c "$1" | docker compose exec -T db sh -c 'psql -U "$POSTGRES_USER" "$POSTGRES_DB"'
