#!/usr/bin/env bash
# Remove the DB volume so the next "start.sh" re-imports the production dump fresh.
set -euo pipefail
cd "$(dirname "$0")/.."

read -p "This will DELETE the local database volume. Continue? [y/N] " ans
case "${ans:-N}" in
  y|Y|yes|YES) ;;
  *) echo "Aborted."; exit 0 ;;
esac

docker compose down -v
echo "DB volume removed. Run ./scripts/start.sh to reboot with a fresh import."
