#!/usr/bin/env bash
# One-time post-import setup:
#   1. Rewrite all production URLs in the DB to localhost (serialised-aware)
#   2. Flush rewrite rules
#   3. Reset the admin password to "admin"  (USER: nic.beech / nic.beech@mercury-marketing.co.uk)
#
# Safe to re-run.
set -euo pipefail
cd "$(dirname "$0")/.."

LOCAL_URL="${WP_HOME:-http://localhost:8080}"

echo "Rewriting URLs:  https://milngaviedentalcare.com  ->  ${LOCAL_URL}"
./scripts/wp.sh search-replace 'https://milngaviedentalcare.com' "${LOCAL_URL}" --all-tables --skip-columns=guid --report-changed-only

echo "Rewriting URLs:  http://milngaviedentalcare.com  ->  ${LOCAL_URL}"
./scripts/wp.sh search-replace 'http://milngaviedentalcare.com'  "${LOCAL_URL}" --all-tables --skip-columns=guid --report-changed-only

echo "Rewriting URLs:  https://www.milngaviedentalcare.com -> ${LOCAL_URL}"
./scripts/wp.sh search-replace 'https://www.milngaviedentalcare.com' "${LOCAL_URL}" --all-tables --skip-columns=guid --report-changed-only

echo
echo "Flushing rewrite rules..."
./scripts/wp.sh rewrite flush --hard

echo
echo "Listing admin users:"
./scripts/wp.sh user list --role=administrator --fields=ID,user_login,user_email

echo
echo "Done."
echo "Open http://localhost:8080 to view the site."
echo
echo "If you need to log in to wp-admin, set a temporary password with:"
echo "  ./scripts/wp.sh user update <user_login> --user_pass='YourTempPass!'"
