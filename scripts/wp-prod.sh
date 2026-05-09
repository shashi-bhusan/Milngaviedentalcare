#!/usr/bin/env bash
# Run any WP-CLI command on the PRODUCTION site over SSH.
# READ-FRIENDLY commands are fine. For anything that mutates data,
# please test on staging first.
#
# Examples:
#   ./scripts/wp-prod.sh option get siteurl
#   ./scripts/wp-prod.sh post list --post_type=page --fields=ID,post_title
set -euo pipefail
ssh -o StrictHostKeyChecking=no hostinger-sankalp \
  "cd \$HOME/domains/milngaviedentalcare.com/public_html && /opt/alt/php82/usr/bin/php /usr/local/bin/wp $*"
