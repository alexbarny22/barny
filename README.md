# WordPress Demo Store Bootstrap

Готовый каркас интернет-магазина на WordPress + WooCommerce с автозаполнением фейковыми товарами.

## Что включено

- Docker Compose окружение (WordPress + MariaDB + WP-CLI bootstrap контейнер).
- Автоматическая установка WordPress и WooCommerce.
- Автоматическая активация темы `storefront`.
- Создание/настройка базовых WooCommerce страниц.
- Генерация демо-товаров для каталога (`FAKE_PRODUCTS_COUNT`).

## Быстрый старт

1. Скопируй файл переменных окружения:

   ```bash
   cp .env.example .env
   ```

2. Запусти проект:

   ```bash
   docker compose up -d
   ```

3. Дождись завершения bootstrap-процесса (установка и наполнение):

   ```bash
   docker compose logs -f cli
   ```

4. Открой сайт:
   - Витрина: `http://localhost:8080`
   - Админка: `http://localhost:8080/wp-admin`

## Дефолтные доступы

Параметры задаются в `.env`:

- `WORDPRESS_ADMIN_USER=admin`
- `WORDPRESS_ADMIN_PASSWORD=admin12345!`
- `WORDPRESS_ADMIN_EMAIL=admin@example.com`

## Что делает bootstrap

Скрипт `scripts/bootstrap-store.sh`:

1. Ждет готовность файлов WordPress и базы данных.
2. Устанавливает WordPress (если еще не установлен).
3. Ставит и активирует WooCommerce.
4. Активирует тему магазина (по умолчанию `storefront`).
5. Включает человеко-понятные URL (`/%postname%/`).
6. Создает стандартные страницы WooCommerce.
7. Запускает генерацию фейковых товаров (`scripts/seed-products.php`).

## Настройка количества демо-товаров

В `.env`:

```env
FAKE_PRODUCTS_COUNT=24
```

Если демо-товары уже существуют, скрипт не дублирует их сверх заданного значения.

## Полезные команды

Остановить проект:

```bash
docker compose down
```

Полный сброс (с удалением БД и файлов WordPress):

```bash
docker compose down -v
docker compose up -d
```
