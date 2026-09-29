# Laravel News Site

Учебный веб-сайт на Laravel: главная страница с галереей, статические страницы, раздел новостей с полным CRUD и пагинацией, регистрация и авторизация через Laravel Sanctum. Всё приложение запускается в Docker.

## Стек

| Компонент | Технология |
|---|---|
| Фреймворк | Laravel 13 |
| Язык | PHP 8.4 (php-fpm, Alpine) |
| Веб-сервер | nginx (stable-alpine) с gzip-сжатием |
| БД | PostgreSQL 16 (Alpine) |
| Аутентификация | Laravel Sanctum |
| Шаблоны | Blade |
| Окружение | Docker Compose + Makefile |

## Функциональность

- **Главная** — карточки-превью из JSON-файла (`public/data/items.json`), клик по превью ведёт на страницу галереи с полноразмерным изображением.
- **О нас** и **Контакты** — страницы, контакты передаются во view массивом из контроллера.
- **Новости** — модель `Article`, миграция, фабрика (Faker) и сидер; полный CRUD (список, просмотр, создание, редактирование, удаление), пагинация по 6 записей, валидация при создании и редактировании.
- **Регистрация и вход** — валидация форм, хеширование пароля, выдача Sanctum-токена при входе.
- **Выход** — удаление токенов, аннулирование сессии, обновление CSRF-токена.
- **Защита маршрутов** — создание, редактирование и удаление новостей доступны только авторизованным пользователям (`auth:sanctum`).

## Структура проекта

```
.
├── app/
│   ├── Http/Controllers/
│   │   ├── MainController.php      # главная, галерея, о нас, контакты
│   │   ├── ArticleController.php   # CRUD новостей
│   │   └── AuthController.php      # регистрация, вход, выход
│   └── Models/                     # Article, User
├── database/
│   ├── factories/ArticleFactory.php
│   ├── migrations/
│   └── seeders/DatabaseSeeder.php
├── docker/
│   ├── nginx/nginx.conf            # конфиг nginx (gzip, fastcgi)
│   └── php/Dockerfile              # образ php-fpm
├── public/
│   ├── css/app.css
│   ├── data/items.json             # данные для главной страницы
│   └── images/
├── resources/views/
│   ├── layouts/app.blade.php       # общий макет
│   ├── auth/                       # формы входа и регистрации
│   └── pages/                      # главная, галерея, о нас, контакты, новости
├── routes/web.php
├── docker-compose.yml
└── Makefile
```

## Быстрый старт

Требования: Docker, Docker Compose, make.

**1. Клонируйте репозиторий**

```bash
git clone <ссылка-на-репозиторий>
cd my-site
```

**2. Создайте файл окружения**

```bash
cp .env.example .env
```

В `.env` укажите параметры подключения к БД (значения должны совпадать с `docker-compose.yml`):

```env
DB_CONNECTION=pgsql
DB_HOST=postgres
DB_PORT=5432
DB_DATABASE=my_site
DB_USERNAME=laravel
DB_PASSWORD=secret
```

`DB_HOST=postgres` — это имя сервиса в Docker-сети, а не `127.0.0.1`.

**3. Соберите и запустите контейнеры**

```bash
make service-start-build
```

**4. Установите зависимости и сгенерируйте ключ приложения**

```bash
docker compose exec app composer install
docker compose exec app php artisan key:generate
```

**5. Накатите миграции и заполните БД тестовыми данными**

```bash
make migration-up
make migration-seed
```

Сидер создаёт 10 новостей через фабрику.

**6. Откройте сайт**

http://localhost:8080

Пользователей в сидере нет — создайте аккаунт на странице регистрации.

## Команды Makefile

| Команда | Что делает |
|---|---|
| `make service-start` | Поднять все контейнеры в фоне |
| `make service-start-build` | Пересобрать образы и поднять контейнеры |
| `make service-stop` | Остановить и удалить контейнеры |
| `make service-restart` | Перезапустить контейнеры |
| `make env-start` | Поднять только PostgreSQL |
| `make env-stop` | Остановить только PostgreSQL |
| `make env-cleanup` | Удалить контейнеры и volume с данными БД (с подтверждением) |
| `make migration-up` | Накатить миграции (`migrate`) |
| `make migration-down` | Откатить последнюю миграцию (`migrate:rollback`) |
| `make migration-fresh` | Пересоздать все таблицы (`migrate:fresh`) |
| `make migration-status` | Показать статус миграций |
| `make migration-seed` | Заполнить БД сидерами (`db:seed`) |

Пересоздать таблицы и сразу заполнить данными:

```bash
make migration-fresh && make migration-seed
```

## Маршруты

| Метод | URL | Имя | Доступ |
|---|---|---|---|
| GET | `/` | `home` | все |
| GET | `/about` | `about` | все |
| GET | `/contacts` | `contacts` | все |
| GET | `/gallery/{id}` | `gallery` | все |
| GET | `/articles` | `articles.index` | все |
| GET | `/articles/{article}` | `articles.show` | все |
| GET, POST | `/register` | `register`, `register.store` | только гости |
| GET, POST | `/login` | `login`, `login.store` | только гости |
| POST | `/logout` | `logout` | авторизованные |
| GET, POST | `/articles/create`, `/articles` | `articles.create`, `articles.store` | авторизованные |
| GET, PUT | `/articles/{article}/edit`, `/articles/{article}` | `articles.edit`, `articles.update` | авторизованные |
| DELETE | `/articles/{article}` | `articles.destroy` | авторизованные |

Актуальный список всегда можно получить командой:

```bash
docker compose exec app php artisan route:list
```

## Как работает аутентификация

1. **Регистрация** — данные формы валидируются (имя, уникальный email, пароль с подтверждением от 6 символов), пароль хешируется, пользователь сохраняется в БД, затем редирект на форму входа.
2. **Вход** — проверка учётных данных через `Auth::attempt()`, пересоздание сессии, выдача нового Sanctum-токена (хранится в таблице `personal_access_tokens`), редирект на главную.
3. **Выход** — удаление всех токенов пользователя, завершение сессии, `session()->invalidate()`, обновление CSRF-токена, редирект на главную.
4. **Защита** — маршруты управления новостями обёрнуты в `middleware('auth:sanctum')`, неавторизованный пользователь перенаправляется на `/login`.

## Подключение к БД с хоста

Для этого порт PostgreSQL необходимо пробросить наружу, так что к базе можно подключиться из DBeaver, pgAdmin или `psql`:
Раскомментировать в docker-compose.yaml в параметрфх сервиса postgres строки:

```docker-compose.yaml
    ports:
        - "5432:5432"
```


| Параметр | Значение |
|---|---|
| Host | `localhost` |
| Port | `5432` |
| Database | `my_site` |
| User | `laravel` |
| Password | `secret` |

## Возможные проблемы

**Ошибка `tempnam(): file created in the system's temporary directory` или ошибки записи в `storage/`**
Процесс php-fpm в контейнере работает от пользователя с UID/GID `1000`. Если ваш пользователь на хосте имеет другие значения (`id -u`, `id -g`), измените `UID` и `GID` в `build.args` сервиса `app` в `docker-compose.yml` и пересоберите образ:

```bash
docker compose build --no-cache app
docker compose up -d
```

Затем на хосте убедитесь, что папки существуют и доступны на запись:

```bash
mkdir -p storage/framework/{sessions,views,cache} storage/logs bootstrap/cache
chmod -R 775 storage bootstrap/cache
```

**nginx постоянно перезапускается**
Проверьте логи: `docker compose logs nginx`. Обычно причина — опечатка в `docker/nginx/nginx.conf`. Конфиг можно проверить командой `docker compose exec nginx nginx -t`.

**`could not find driver` при запуске artisan на хосте**
На хосте не установлено расширение `pdo_pgsql`. Проще выполнять все artisan-команды внутри контейнера: `docker compose exec app php artisan ...`.

**Ошибка `relation "..." does not exist`**
Не накачены миграции — выполните `make migration-up`.

## Автор

Зарубин Дмитрий Николаевич, группа 251-321
