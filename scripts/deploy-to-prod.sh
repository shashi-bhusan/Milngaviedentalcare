#!/usr/bin/env bash
# Deploy local theme + plugin code to PRODUCTION.
#
# !! Only run this AFTER changes have been validated on staging.
# !! Requires explicit "yes-I-am-sure" confirmation.
#
# Pushes the same paths as deploy-to-staging.sh, just to public_html instead.
# NEVER touches wp-config.php, .htaccess, or the database.
set -euo pipefail
cd "$(dirname "$0")/.."

REMOTE_HOST="hostinger-sankalp"
REMOTE_BASE="\$HOME/domains/milngaviedentalcare.com/public_html"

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

echo "==================================================="
echo "  *** DEPLOY LOCAL CODE  ->  PRODUCTION ***"
echo "  Target: ${REMOTE_HOST}:${REMOTE_BASE}"
echo "==================================================="
echo

for path in "${PATHS[@]}"; do
  if [ -d "wordpress/$path" ]; then
    echo "--- DRY-RUN preview for: $path ---"
    rsync -azn --delete "${EXCLUDES[@]}" \
      -e "ssh -o StrictHostKeyChecking=no" \
      "wordpress/$path" \
      "${REMOTE_HOST}:${REMOTE_BASE}/$path" \
      | sed -n '1,60p'
    echo
  fi
done

echo "READ THE ABOVE CAREFULLY."
echo "This will deploy to the LIVE production site."
read -p "Type the word PROD to continue: " ans
if [ "${ans}" != "PROD" ]; then echo "Aborted."; exit 1; fi

for path in "${PATHS[@]}"; do
  if [ -d "wordpress/$path" ]; then
    echo "--- Deploying to PROD: $path ---"
    rsync -az --delete "${EXCLUDES[@]}" \
      -e "ssh -o StrictHostKeyChecking=no" \
      "wordpress/$path" \
      "${REMOTE_HOST}:${REMOTE_BASE}/$path"
  fi
done

echo
echo "Done. Verify at https://milngaviedentalcare.com/"
