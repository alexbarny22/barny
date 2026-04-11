#!/usr/bin/env bash

set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
PROJECT_ROOT="$(cd "${SCRIPT_DIR}/.." && pwd)"

if [[ ! -f "${PROJECT_ROOT}/.env" ]]; then
  cp "${PROJECT_ROOT}/.env.example" "${PROJECT_ROOT}/.env"
fi

set -a
source "${PROJECT_ROOT}/.env"
set +a

cd "${PROJECT_ROOT}"

echo "Starting WordPress + MariaDB containers..."
docker compose up -d db wordpress

echo "Waiting for WordPress to become reachable..."
for attempt in $(seq 1 40); do
  if docker compose run --rm --profile tools wpcli core version >/dev/null 2>&1; then
    break
  fi

  sleep 3
  if [[ "${attempt}" -eq 40 ]]; then
    echo "WordPress container did not become ready in time." >&2
    exit 1
  fi
done

if ! docker compose run --rm --profile tools wpcli core is-installed >/dev/null 2>&1; then
  echo "Installing WordPress..."
  docker compose run --rm --profile tools wpcli core install \
    --url="${WP_URL}" \
    --title="${WP_TITLE}" \
    --admin_user="${WP_ADMIN_USER}" \
    --admin_password="${WP_ADMIN_PASSWORD}" \
    --admin_email="${WP_ADMIN_EMAIL}" \
    --skip-email
else
  echo "WordPress already installed, skipping core installation."
fi

echo "Installing and activating WooCommerce..."
docker compose run --rm --profile tools wpcli plugin install woocommerce --activate

echo "Installing and activating Storefront theme..."
docker compose run --rm --profile tools wpcli theme install storefront --activate

echo "Ensuring WooCommerce pages exist..."
docker compose run --rm --profile tools wpcli eval '
if ( class_exists("WC_Install") ) {
  WC_Install::create_pages();
}'

echo "Configuring permalink structure..."
docker compose run --rm --profile tools wpcli rewrite structure '/%postname%/' --hard
docker compose run --rm --profile tools wpcli rewrite flush --hard

echo "Creating fake products..."
docker compose run --rm --profile tools \
  -v "${PROJECT_ROOT}/scripts:/workspace/scripts" \
  wpcli eval-file /workspace/scripts/seed-products.php

echo
echo "Store is ready:"
echo "  URL: ${WP_URL}"
echo "  Admin: ${WP_URL}/wp-admin"
echo "  Login: ${WP_ADMIN_USER}"
echo "  Password: ${WP_ADMIN_PASSWORD}"
