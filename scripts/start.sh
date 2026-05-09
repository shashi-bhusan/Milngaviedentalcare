#!/usr/bin/env bash
# Boot the local WordPress stack (DB + WP + phpMyAdmin) in the background.
set -euo pipefail
cd "$(dirname "$0")/.."

if ! command -v docker >/dev/null 2>&1; then
  echo "ERROR: Docker is not installed."
  echo "Install Docker Desktop from https://www.docker.com/products/docker-desktop/ and re-run."
  exit 1
fi

if [ ! -f .env ]; then
  echo ".env not found - creating one from .env.example"
  cp .env.example .env
fi

echo "Starting containers..."
docker compose up -d

echo
echo "Waiting for WordPress to come up..."
for i in $(seq 1 60); do
  if curl -sSf -o /dev/null http://localhost:8080; then
    echo "WordPress is responding."
    break
  fi
  sleep 2
done

echo
echo "===================================================="
echo "  Local site:    http://localhost:8080"
echo "  phpMyAdmin:    http://localhost:8081"
echo "  MySQL host:    127.0.0.1:3307  (from host machine)"
echo "===================================================="
echo
echo "Next step (only required ONCE, after first boot):"
echo "  ./scripts/post-import.sh"
echo
echo "It rewrites the site URLs in the database from"
echo "  https://milngaviedentalcare.com  ->  http://localhost:8080"
