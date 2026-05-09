#!/usr/bin/env bash
# Pull theme + plugin code FROM staging into local wordpress/.
# Useful if you've made edits on the server and want to sync them down.
set -euo pipefail
cd "$(dirname "$0")/.."

REMOTE_HOST="hostinger-sankalp"
REMOTE_BASE="\$HOME/domains/milngaviedentalcare.com/public_html/staging"

EXCLUDES=(
  --exclude="wp-config.php"
  --exclude="*.log"
  --exclude="error_log"
  --exclude="debug.log"
  --exclude=".DS_Store"
  --exclude="*.bk"
  --exclude=".git/"
)

PATHS=(
  "wp-content/themes/"
  "wp-content/plugins/"
  "wp-content/mu-plugins/"
)

echo "Pulling theme/plugin code from STAGING -> local wordpress/"
for path in "${PATHS[@]}"; do
  echo "--- $path ---"
  rsync -az --delete "${EXCLUDES[@]}" \
    -e "ssh -o StrictHostKeyChecking=no" \
    "${REMOTE_HOST}:${REMOTE_BASE}/$path" \
    "wordpress/$path"
done
echo "Done."
