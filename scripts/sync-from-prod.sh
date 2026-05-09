#!/usr/bin/env bash
# Re-pull the latest files + database from the live Hostinger site.
# Requires the SSH alias "hostinger-sankalp" (see ~/.ssh/config).
# Requires .credentials file with DB_NAME, DB_USER, DB_PASS (see .credentials.example)
set -euo pipefail
cd "$(dirname "$0")/.."

# Load credentials from .credentials file
if [ ! -f .credentials ]; then
  echo "ERROR: .credentials file not found."
  echo "Copy .credentials.example to .credentials and fill in the values."
  exit 1
fi
source .credentials

REMOTE_HOST="hostinger-sankalp"
REMOTE_PATH="\$HOME/domains/milngaviedentalcare.com/public_html"

echo "==> Syncing files (excluding logs / backups / Tiny-Manager backdoor)"
rsync -az --delete \
  --exclude='*.wpress' \
  --exclude='ai1wm-backups/' \
  --exclude='wp-snapshots/' \
  --exclude='wflogs/' \
  --exclude='upgrade/' \
  --exclude='upgrade-temp-backup/' \
  --exclude='dentalcare-com-*-EXTRACTED-ARCHIVE/' \
  --exclude='DO_NOT_UPLOAD_HERE' \
  --exclude='wp-cache.php' \
  --exclude='*.log' \
  --exclude='error_log' \
  --exclude='debug.log' \
  --exclude='.htaccess.bk' \
  --exclude='.htaccess.old-*' \
  --exclude='.private/' \
  --exclude='wp-config.php' \
  -e "ssh -o StrictHostKeyChecking=no" \
  "${REMOTE_HOST}:${REMOTE_PATH}/" \
  ./wordpress/

echo "==> Dumping production database"
ssh "${REMOTE_HOST}" \
  "mysqldump --no-tablespaces --single-transaction --routines --triggers --events --add-drop-table -h 127.0.0.1 -u ${DB_USER} -p'${DB_PASS}' ${DB_NAME} | gzip -9" \
  > database/init/01-prod-dump.sql.gz

gunzip -kf database/init/01-prod-dump.sql.gz
mv -f database/init/01-prod-dump.sql database/milngaviedentalcare-prod.sql

echo
echo "Files synced and DB dump refreshed."
echo "To load the new dump into MySQL, reset the volume and restart:"
echo "  ./scripts/reset.sh && ./scripts/start.sh && ./scripts/post-import.sh"
