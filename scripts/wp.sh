#!/usr/bin/env bash
# Run any WP-CLI command against the local site.
# Examples:
#   ./scripts/wp.sh option get siteurl
#   ./scripts/wp.sh user list
#   ./scripts/wp.sh search-replace 'https://milngaviedentalcare.com' 'http://localhost:8080' --skip-columns=guid
set -euo pipefail
cd "$(dirname "$0")/.."

docker compose --profile cli run --rm wpcli "$@"
