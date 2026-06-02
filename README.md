# Clothing Recommendation System

Система рекомендаций одежды с возможностью просмотра каталога, добавления товаров в избранное и корзину, оформления заказа и администрирования каталога.

## Технологии

* PHP
* PostgreSQL
* Docker
* HTML5
* CSS3
* JavaScript
* jQuery

## Возможности

### Для пользователей

* Регистрация и авторизация
* Просмотр каталога одежды
* Категории:

  * Women
  * Men
  * Unisex
* Добавление товаров в избранное
* Добавление товаров в корзину
* Оформление заказа
* Личный кабинет

### Для администратора

* Добавление товаров
* Просмотр клиентов
* Просмотр заказов

## Архитектура проекта

```text
├── home.php
├── login.php
├── register.php
├── women.php
├── men.php
├── unisex.php
├── likes.php
├── bag.php
├── human.php
├── add_product.php
├── view_clients.php
├── view_orders.php
├── Dockerfile
├── docker-compose.yml
└── init.sql
```

## Запуск через Docker

Сборка контейнеров:

```bash
docker compose up -d --build
```

Создание таблиц:

```bash
docker exec -i clothing-postgres psql -U postgres -d maria < init.sql
```

Открыть приложение:

```text
http://localhost:8080/home.php
```

## Данные для входа

Администратор:

```text
Логин: admin
Пароль: admin123
```

---

# Скриншоты

## Главная страница

![Главная](screenshots/home.png)
![Главная](screenshots/home1.png)

## Каталог женской одежды

![Women](screenshots/women.png)

## Избранное

![Likes](screenshots/likes.png)

## Корзина

![Cart](screenshots/cart.png)


## Автор

Мария Белобрух

Студентка направления «Программная инженерия»

Донской государственный технический университет
