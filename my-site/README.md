# Laravel News Site

Учебный веб-сайт на Laravel: главная страница с галереей, статические страницы, раздел новостей с полным CRUD и пагинацией, регистрация и авторизация через Laravel Sanctum, роли пользователей с разграничением прав через политики и шлюзы, а также комментарии к новостям. Всё приложение запускается в Docker.

## Стек

| Компонент | Технология |
|---|---|
| Фреймворк | Laravel 13 |
| Язык | PHP 8.4 (php-fpm, Alpine) |
| Веб-сервер | nginx (stable-alpine) с gzip-сжатием |
| БД | PostgreSQL 16 (Alpine) |
| Аутентификация | Laravel Sanctum |
| Авторизация | Policies + Gates (роли) |
| Шаблоны | Blade |
| Окружение | Docker Compose + Makefile |

## Функциональность

- **Главная** — карточки-превью из JSON-файла (`public/data/items.json`), клик по превью ведёт на страницу галереи с полноразмерным изображением.
- **О нас** и **Контакты** — страницы, контакты передаются во view массивом из контроллера.
- **Новости** — модель `Article`, миграция, фабрика (Faker) и сидер; полный CRUD (список, просмотр, создание, редактирование, удаление), пагинация по 6 записей, валидация при создании и редактировании.
- **Комментарии** — модель `Comment`, привязана к новости и к пользователю; на странице новости выводится список комментариев с автором и датой, авторизованный пользователь может оставить комментарий, модератор — удалить любой.
- **Роли и права доступа** — роли `moderator` и `reader`, разграничение прав через политики (`ArticlePolicy`, `CommentPolicy`) и шлюзы. Управление новостями и модерация комментариев доступны только модератору; отказ показывает страницу `403` с понятным текстом.
- **Регистрация и вход** — валидация форм, хеширование пароля, выдача Sanctum-токена при входе.
- **Выход** — удаление токенов, аннулирование сессии, обновление CSRF-токена.

## Структура проекта

```
.
├── app/
│   ├── Http/Controllers/
│   │   ├── MainController.php       # главная, галерея, о нас, контакты
│   │   ├── ArticleController.php    # CRUD новостей (с проверкой прав)
│   │   ├── CommentController.php    # добавление и удаление комментариев
│   │   └── AuthController.php       # регистрация, вход, выход
│   ├── Models/                      # Article, Comment, Role, User
│   ├── Policies/                    # ArticlePolicy, CommentPolicy
│   └── Providers/
│       └── AuthServiceProvider.php  # регистрация политик, Gate::before, шлюз add-comment
├── bootstrap/
│   └── app.php                      # роутинг, обработка AccessDeniedHttpException → 403
├── database/
│   ├── factories/ArticleFactory.php
│   ├── migrations/                  # users, articles, sanctum, roles, comments
│   └── seeders/
│       ├── DatabaseSeeder.php       # роли + модератор + 10 новостей
│       ├── RoleSeeder.php           # роли moderator и reader
│       └── ModeratorSeeder.php      # пользователь-модератор
├── docker/
│   ├── nginx/nginx.conf             # конфиг nginx (gzip, fastcgi)
│   └── php/Dockerfile               # образ php-fpm
├── public/
│   ├── css/app.css
│   ├── data/items.json              # данные для главной страницы
│   └── images/
├── resources/views/
│   ├── layouts/app.blade.php        # общий макет
│   ├── errors/403.blade.php         # страница отказа в доступе
│   ├── auth/                        # формы входа и регистрации
│   └── pages/                       # главная, галерея, о нас, контакты, новости
├── routes/web.php
├── docker-compose.yaml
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

В `.env` укажите параметры подключения к БД (значения должны совпадать с `docker-compose.yaml`):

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

Сидер создаёт роли (`moderator`, `reader`), пользователя-модератора и 10 новостей через фабрику.

**6. Откройте сайт**

http://localhost:8080

Готовый аккаунт модератора из сидера:

| Email | Пароль |
|---|---|
| `moderator@example.com` | `moderator` |

Обычного пользователя (роль `reader`) можно создать на странице регистрации.

## Роли и права доступа

В системе две роли (таблица `roles`, у пользователя — внешний ключ `role_id`):

| Роль | `name` | Права |
|---|---|---|
| Модератор | `moderator` | полный доступ: создание, редактирование и удаление новостей, удаление любых комментариев |
| Читатель | `reader` | просмотр новостей, добавление собственных комментариев |

Как это устроено:

- **`Gate::before`** в `AuthServiceProvider` срабатывает раньше всех политик и шлюзов: модератору разрешено всё. Для остальных решение передаётся дальше в политику или шлюз.
- **`ArticlePolicy`** и **`CommentPolicy`** для не-модераторов возвращают `Response::deny(...)` с текстом причины — поэтому управлять новостями и модерировать комментарии может только модератор.
- **Шлюз `add-comment`** разрешает оставлять комментарий любому авторизованному пользователю; гостю возвращается предложение войти.
- Отказ (`AccessDeniedHttpException`) перехватывается в `bootstrap/app.php` и рендерит страницу `errors/403` с сообщением из `Response::deny()`.

## Модель данных и связи

| Модель | Связи |
|---|---|
| `User` | `belongsTo` Role, `hasMany` Comment |
| `Role` | `hasMany` User |
| `Article` | `hasMany` Comment |
| `Comment` | `belongsTo` Article, `belongsTo` User |

Внешние ключи:

- `users.role_id` → `roles.id`, `nullable`, при удалении роли обнуляется (`nullOnDelete`).
- `comments.article_id` → `articles.id` и `comments.user_id` → `users.id`, оба с каскадным удалением (`cascadeOnDelete`).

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
| GET, POST | `/articles/create`, `/articles` | `articles.create`, `articles.store` | только модератор |
| GET, PUT | `/articles/{article}/edit`, `/articles/{article}` | `articles.edit`, `articles.update` | только модератор |
| DELETE | `/articles/{article}` | `articles.destroy` | только модератор |
| POST | `/articles/{article}/comments` | `comments.store` | авторизованные |
| DELETE | `/comments/{comment}` | `comments.destroy` | только модератор |

Маршруты управления обёрнуты в `middleware('auth:sanctum')`, а права внутри проверяются политиками и шлюзами: авторизованный, но не являющийся модератором пользователь получит страницу `403`.

Актуальный список всегда можно получить командой:

```bash
docker compose exec app php artisan route:list
```

## Как работает аутентификация

1. **Регистрация** — данные формы валидируются (имя, уникальный email, пароль с подтверждением от 6 символов), пароль хешируется, пользователь сохраняется в БД, затем редирект на форму входа.
2. **Вход** — проверка учётных данных через `Auth::attempt()`, пересоздание сессии, выдача нового Sanctum-токена (хранится в таблице `personal_access_tokens`), редирект на главную.
3. **Выход** — удаление всех токенов пользователя, завершение сессии, `session()->invalidate()`, обновление CSRF-токена, редирект на главную.
4. **Защита** — маршруты управления новостями и комментариями обёрнуты в `middleware('auth:sanctum')`, неавторизованный пользователь перенаправляется на `/login`, а права на само действие проверяют политики и шлюзы (см. раздел «Роли и права доступа»).

## Подключение к БД с хоста

Для этого порт PostgreSQL необходимо пробросить наружу, так что к базе можно подключиться из DBeaver, pgAdmin или `psql`:
Раскомментировать в `docker-compose.yaml` в параметрах сервиса `postgres` строки:

```yaml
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
Процесс php-fpm в контейнере работает от пользователя с UID/GID `1000`. Если ваш пользователь на хосте имеет другие значения (`id -u`, `id -g`), измените `UID` и `GID` в `build.args` сервиса `app` в `docker-compose.yaml` и пересоберите образ:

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

**Страница `403` при создании/редактировании новостей**
Действие выполняется под обычным пользователем (роль `reader`). Управлять новостями может только модератор — войдите под аккаунтом из сидера (`moderator@example.com` / `moderator`) или назначьте своему пользователю `role_id` роли `moderator`.

## Автор

Зарубин Дмитрий Николаевич, группа 251-321
