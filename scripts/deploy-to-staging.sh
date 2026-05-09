#!/usr/bin/env bash
# Deploy local theme + plugin code to STAGING.
#
# What it pushes:
#   wp-content/themes/         -> staging/wp-content/themes/
#   wp-content/plugins/        -> staging/wp-content/plugins/
#   wp-content/mu-plugins/     -> staging/wp-content/mu-plugins/
#
# What it does NOT touch:
#   - staging wp-config.php  (env-specific)
#   - staging .htaccess      (env-specific)
#   - staging wp-content/uploads/   (use deploy-uploads.sh if needed)
#   - staging DB             (use a separate sync script if you want to refresh data)
#   - prod public_html       (this script ONLY targets /staging)
#
# Safety:
#   - rsync is run with --dry-run first; you must confirm before the real run.
#   - It hard-excludes wp-config.php, debug logs, backup files.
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

echo "==================================================="
echo "  DEPLOY LOCAL CODE  ->  STAGING"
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
      | sed -n '1,40p'
    echo
  fi
done

read -p "Proceed with the actual deploy to STAGING? [y/N] " ans
case "${ans:-N}" in y|Y|yes|YES) ;; *) echo "Aborted."; exit 0 ;; esac

for path in "${PATHS[@]}"; do
  if [ -d "wordpress/$path" ]; then
    echo "--- Deploying: $path ---"
    rsync -az --delete "${EXCLUDES[@]}" \
      -e "ssh -o StrictHostKeyChecking=no" \
      "wordpress/$path" \
      "${REMOTE_HOST}:${REMOTE_BASE}/$path"
  fi
done

echo
echo "Done. Verify at https://staging.milngaviedentalcare.com/"
