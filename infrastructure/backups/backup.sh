#!/usr/bin/env bash
# Nightly database + document backup. Schedule via cron. Copy $DEST off-server.
set -euo pipefail
DEST="${BACKUP_DIR:-/var/backups/skybodpass}"
STAMP="$(date +%F-%H%M)"
mkdir -p "$DEST"
mysqldump --single-transaction --routines "${DB_DATABASE:-skybodpass}" | gzip > "$DEST/db-$STAMP.sql.gz"
tar -czf "$DEST/documents-$STAMP.tar.gz" -C "$(dirname "$0")/../../api/storage/app" private
find "$DEST" -type f -mtime +30 -delete
