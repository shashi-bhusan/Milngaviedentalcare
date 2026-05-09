#!/usr/bin/env bash
# Stop the local containers (data is preserved).
set -euo pipefail
cd "$(dirname "$0")/.."
docker compose down
echo "Containers stopped. DB volume preserved."
echo "To wipe the DB and re-import the production dump on next start, run: ./scripts/reset.sh"
