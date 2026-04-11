# Barny Store

Готовый демо-магазин на WordPress + WooCommerce.

## Что внутри

- Docker-окружение для WordPress и MariaDB
- Автоматическая установка WordPress и WooCommerce
- Кастомная тема `Barny Store`
- Автосидинг демо-страниц, категорий и фейковых товаров
- Готовые страницы: главная, каталог, корзина, checkout, аккаунт, контакты

## Быстрый старт

```bash
docker compose up -d
docker compose run --rm setup
```

После запуска сайт будет доступен по адресу:

- Витрина: http://localhost:8080
- Админка: http://localhost:8080/wp-admin

Демо-доступ в админку:

- Логин: `admin`
- Пароль: `admin12345`

## Что произойдет при инициализации

Сервис `setup` автоматически:

1. завершит установку WordPress,
2. установит и активирует WooCommerce,
3. включит тему `Barny Store`,
4. создаст страницы магазина,
5. добавит категории и фейковые товары.

## Полезные команды

```bash
docker compose ps
docker compose logs wordpress
docker compose logs setup
docker compose down
```

## Дальнейшая адаптация

Сейчас магазин оформлен как готовая демо-витрина. Если нужен вариант строго по образцу, достаточно заменить тексты, цвета, изображения и при необходимости подправить шаблоны темы в:

```text
wp-content/themes/barny-store/
```
