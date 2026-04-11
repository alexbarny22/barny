#!/usr/bin/env bash
# Настраивает WordPress + WooCommerce и добавляет демо-товары (фейковые данные).
# Запуск из корня репозитория: ./scripts/setup-demo-shop.sh
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT"

WP_URL="${WP_URL:-http://localhost:8080}"
WP_TITLE="${WP_TITLE:-Демо-магазин Barny}"
WP_ADMIN_USER="${WP_ADMIN_USER:-admin}"
WP_ADMIN_PASSWORD="${WP_ADMIN_PASSWORD:-admin}"
WP_ADMIN_EMAIL="${WP_ADMIN_EMAIL:-admin@example.test}"

run_wp() {
  docker compose run --rm -T wpcli "$@"
}

echo "Запуск контейнеров (MySQL + WordPress)..."
docker compose up -d db wordpress

echo "Ожидание HTTP WordPress..."
for _ in $(seq 1 90); do
  if curl -sf -o /dev/null "$WP_URL/wp-login.php" 2>/dev/null; then
    break
  fi
  sleep 2
done

if ! curl -sf -o /dev/null "$WP_URL/wp-login.php" 2>/dev/null; then
  echo "WordPress не отвечает на $WP_URL — проверьте WP_PORT и что контейнеры запущены." >&2
  exit 1
fi

if ! run_wp core is-installed 2>/dev/null; then
  echo "Установка WordPress..."
  run_wp core install \
    --url="$WP_URL" \
    --title="$WP_TITLE" \
    --admin_user="$WP_ADMIN_USER" \
    --admin_password="$WP_ADMIN_PASSWORD" \
    --admin_email="$WP_ADMIN_EMAIL" \
    --skip-email
fi

if ! run_wp plugin is-installed woocommerce 2>/dev/null; then
  echo "Установка WooCommerce..."
  run_wp plugin install woocommerce --activate
else
  run_wp plugin activate woocommerce 2>/dev/null || true
fi

run_wp plugin is-active woocommerce 2>/dev/null || run_wp plugin activate woocommerce

if ! run_wp theme is-active storefront 2>/dev/null; then
  echo "Установка темы Storefront (витрина как у классического WooCommerce)..."
  run_wp theme install storefront --activate
fi

run_wp core language install ru_RU --activate 2>/dev/null || true
run_wp language plugin install woocommerce ru_RU --activate 2>/dev/null || true

run_wp rewrite structure '/%postname%/' --hard
run_wp rewrite flush --hard

run_wp eval 'if (class_exists("WC_Install")) { WC_Install::install_pages(); }' 2>/dev/null || true

PRODUCT_COUNT="$(run_wp post list --post_type=product --format=count --user=1 2>/dev/null | tr -d '\r\n' || true)"
PRODUCT_COUNT="${PRODUCT_COUNT:-0}"
[[ "$PRODUCT_COUNT" =~ ^[0-9]+$ ]] || PRODUCT_COUNT=0

if [[ "$PRODUCT_COUNT" -gt 0 ]] && [[ "${FORCE_DEMO_PRODUCTS:-}" != "1" ]]; then
  echo "Товары уже есть ($PRODUCT_COUNT). Повторное наполнение пропущено. Для принудительного добавления: FORCE_DEMO_PRODUCTS=1 $0"
  echo ""
  echo "Сайт: $WP_URL"
  echo "Админка: $WP_URL/wp-admin/ (логин: $WP_ADMIN_USER / пароль: $WP_ADMIN_PASSWORD)"
  exit 0
fi

echo "Добавление демо-товаров с картинками-заглушками..."

add_simple_product() {
  local name="$1" price="$2" desc="$3" seed="$4"
  local img pid
  img="$(run_wp --user=1 media import "https://picsum.photos/seed/${seed}/800/800" --porcelain)"
  pid="$(run_wp --user=1 wc product create \
    --name="$name" \
    --type=simple \
    --regular_price="$price" \
    --porcelain)"
  run_wp --user=1 post update "$pid" --post_content="$desc" >/dev/null
  run_wp --user=1 post meta update "$pid" _thumbnail_id "$img" >/dev/null
  echo "  — $name ($price ₽)"
}

add_simple_product "Кроссовки Urban Step" "3490" "Лёгкая подошва, верх из комбинированных материалов. Подойдут для города и коротких пробежек." "demo-urban-step"
add_simple_product "Рюкзак Trail 28" "2890" "Объём 28 л, отделение для ноутбука, водоотталкивающее покрытие." "demo-trail-28"
add_simple_product "Футболка Basic Cotton" "990" "Плотный хлопок, нейтральный крой. Демонстрационный артикул без реальной поставки." "demo-basic-cotton"
add_simple_product "Куртка Windblock" "5990" "Ветрозащита, капюшон, демо-описание для витрины." "demo-windblock"
add_simple_product "Кружка Ceramic Matte" "590" "Керамика 350 мл, матовое покрытие. Имитация товара для оформления каталога." "demo-mug-matte"
add_simple_product "Наушники Studio One" "4290" "Демо-модель наушников: карточка товара и цена вымышлены." "demo-headphones"
add_simple_product "Коврик для йоги Pro" "2190" "Плотность и размер указаны для примера витрины." "demo-yoga-mat"
add_simple_product "Набор кухонных ножей (4 шт.)" "4590" "Набор для демонстрации категории «Дом и кухня»." "demo-knives"

echo ""
echo "Готово."
echo "Витрина: $WP_URL"
echo "Админка: $WP_URL/wp-admin/"
echo "Логин: $WP_ADMIN_USER  Пароль: $WP_ADMIN_PASSWORD"
echo "(Смените пароль, если сайт выведете в интернет.)"
