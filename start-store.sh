#!/usr/bin/env bash
# ============================================================
# Barny Shop — WordPress + WooCommerce startup script
# ============================================================
# Usage: bash start-store.sh
# The shop will be available at http://localhost:8080
# Admin panel: http://localhost:8080/wp-admin
#   Login:    admin
#   Password: Admin@12345
# ============================================================

set -euo pipefail

WORDPRESS_DIR="$(cd "$(dirname "$0")/wordpress" && pwd)"
DB_NAME="wordpress"
DB_USER="wpuser"
DB_PASS="wppassword123"

echo "==> Starting MariaDB..."
sudo service mariadb start || true

echo "==> Waiting for MariaDB to be ready..."
for i in $(seq 1 10); do
    if sudo mysql -u root -e "SELECT 1;" &>/dev/null; then break; fi
    sleep 1
done

echo "==> Ensuring database exists..."
sudo mysql -e "CREATE DATABASE IF NOT EXISTS ${DB_NAME} CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" 2>/dev/null || true
sudo mysql -e "CREATE USER IF NOT EXISTS '${DB_USER}'@'localhost' IDENTIFIED BY '${DB_PASS}';" 2>/dev/null || true
sudo mysql -e "GRANT ALL PRIVILEGES ON ${DB_NAME}.* TO '${DB_USER}'@'localhost';" 2>/dev/null || true
sudo mysql -e "FLUSH PRIVILEGES;" 2>/dev/null || true

echo "==> Starting PHP-FPM..."
sudo service php8.3-fpm start || true

echo "==> Starting Nginx..."
sudo service nginx start || true

echo ""
echo "============================================================"
echo "  Barny Shop is running!"
echo "  Store:      http://localhost:8080"
echo "  Admin:      http://localhost:8080/wp-admin"
echo "  Login:      admin"
echo "  Password:   Admin@12345"
echo "============================================================"
