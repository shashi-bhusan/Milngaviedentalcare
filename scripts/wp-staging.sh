#!/usr/bin/env bash
# Run any WP-CLI command on the STAGING site over SSH.
# Examples:
#   ./scripts/wp-staging.sh option get siteurl
#   ./scripts/wp-staging.sh user list
#   ./scripts/wp-staging.sh search-replace 'foo' 'bar' --skip-columns=guid
set -euo pipefail
ssh -o StrictHostKeyChecking=no hostinger-sankalp \
  "cd \$HOME/domains/milngaviedentalcare.com/public_html/staging && /opt/alt/php82/usr/bin/php /usr/local/bin/wp $*"
