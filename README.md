# barny

Готовый демо-магазин на WordPress + WooCommerce с автозаполнением фейковыми товарами.

## Что уже настроено

- Docker Compose для WordPress + MariaDB + WP-CLI
- Автоматическая установка WooCommerce
- Активация темы Storefront
- Автоматическое создание базовых страниц
- Сидер на 12 фейковых товаров (идемпотентный, без дублей по SKU)

## Быстрый старт

1. Подготовьте `.env`:

   ```bash
   cp .env.example .env
   ```

2. Поднимите контейнеры:

   ```bash
   docker compose up -d
   ```

3. Выполните первичную настройку магазина:

   ```bash
   bash scripts/bootstrap-store.sh
   ```

4. Откройте сайт:

   - Витрина: `http://localhost:8080`
   - Админка: `http://localhost:8080/wp-admin`

## Данные для входа по умолчанию

- Логин: `admin`
- Пароль: `admin12345`

(Можно изменить в `.env` до запуска bootstrap-скрипта.)

## Полезные команды

Остановить проект:

```bash
docker compose down
```

Полная очистка (включая БД):

```bash
docker compose down -v
rm -rf wordpress
```
