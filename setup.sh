#!/bin/bash
set -euo pipefail

echo "============================================"
echo "  Barny Store — Full Setup"
echo "============================================"
echo ""

if [ ! -f .env ]; then
  echo "==> Creating .env from .env.example..."
  cp .env.example .env
fi

source .env 2>/dev/null || true

echo "==> Starting Docker containers..."
docker compose up -d wordpress db phpmyadmin

echo "==> Waiting for WordPress container to be ready..."
until docker compose exec -T wordpress curl -sf http://localhost/wp-admin/install.php > /dev/null 2>&1 || \
      docker compose exec -T wordpress test -f /var/www/html/wp-includes/version.php; do
  echo "    Waiting..."
  sleep 5
done

echo "==> WordPress container is up!"
echo ""

run_setup_script() {
  local script="$1"
  local name
  name=$(basename "$script")
  echo ""
  echo "──────────────────────────────────────────"
  echo "  Running: $name"
  echo "──────────────────────────────────────────"
  docker compose run --rm \
    -e SITE_URL="${SITE_URL:-http://localhost:8080}" \
    -e SITE_TITLE="${SITE_TITLE:-Barny Store}" \
    -e ADMIN_USER="${ADMIN_USER:-admin}" \
    -e ADMIN_PASSWORD="${ADMIN_PASSWORD:-admin123}" \
    -e ADMIN_EMAIL="${ADMIN_EMAIL:-admin@barny.local}" \
    wpcli sh "/setup/$name"
}

for script in setup/0*.sh; do
  run_setup_script "$script"
done

echo ""
echo "============================================"
echo "  ✓ Barny Store is ready!"
echo "============================================"
echo ""
echo "  Store:       ${SITE_URL:-http://localhost:8080}"
echo "  Admin:       ${SITE_URL:-http://localhost:8080}/wp-admin"
echo "  phpMyAdmin:  http://localhost:${PMA_PORT:-8081}"
echo ""
echo "  Admin login: ${ADMIN_USER:-admin}"
echo "  Admin pass:  ${ADMIN_PASSWORD:-admin123}"
echo ""
echo "  Demo coupons: WELCOME10, SALE500, FREESHIP"
echo ""
