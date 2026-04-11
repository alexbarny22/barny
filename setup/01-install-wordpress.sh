#!/bin/bash
set -euo pipefail

SITE_URL="${SITE_URL:-http://localhost:8080}"
SITE_TITLE="${SITE_TITLE:-Barny Store}"
ADMIN_USER="${ADMIN_USER:-admin}"
ADMIN_PASSWORD="${ADMIN_PASSWORD:-admin123}"
ADMIN_EMAIL="${ADMIN_EMAIL:-admin@barny.local}"

echo "==> Waiting for WordPress files..."
until [ -f /var/www/html/wp-includes/version.php ]; do
  sleep 2
done

echo "==> Checking if WordPress is already installed..."
if wp core is-installed 2>/dev/null; then
  echo "    WordPress already installed. Skipping."
else
  echo "==> Installing WordPress core..."
  wp core install \
    --url="$SITE_URL" \
    --title="$SITE_TITLE" \
    --admin_user="$ADMIN_USER" \
    --admin_password="$ADMIN_PASSWORD" \
    --admin_email="$ADMIN_EMAIL" \
    --skip-email
fi

echo "==> Configuring WordPress settings..."
wp option update blogdescription "Your one-stop online shop"
wp option update timezone_string "Europe/Moscow"
wp option update date_format "d.m.Y"
wp option update time_format "H:i"
wp option update start_of_week 1
wp option update permalink_structure "/%postname%/"

wp rewrite flush

echo "==> WordPress core ready!"
