# Laravel News Site

Учебный веб-сайт на Laravel: главная страница с галереей, статические страницы, раздел новостей с полным CRUD и пагинацией, регистрация и авторизация через Laravel Sanctum, роли пользователей с разграничением прав через политики и шлюзы, комментарии к новостям с премодерацией и почтовые уведомления модераторам о новых статьях. Всё приложение запускается в Docker.

## Стек

| Компонент | Технология |
|---|---|
| Фреймворк | Laravel 13 |
| Язык | PHP 8.4 (php-fpm, Alpine) |
| Веб-сервер | nginx (stable-alpine) с gzip-сжатием |
| БД | PostgreSQL 16 (Alpine) |
| Аутентификация | Laravel Sanctum |
| Авторизация | Policies + Gates (роли) |
| Почта | SMTP (mail.ru) |
| Пуш-уведомления | Pusher + Laravel Echo, Vue 3, Vite |
| Шаблоны | Blade |
| Окружение | Docker Compose + Makefile |

## Функциональность

- **Главная** — карточки-превью из JSON-файла (`public/data/items.json`), клик по превью ведёт на страницу галереи с полноразмерным изображением.
- **О нас** и **Контакты** — страницы, контакты передаются во view массивом из контроллера.
- **Новости** — модель `Article`, миграция, фабрика (Faker) и сидер; полный CRUD (список, просмотр, создание, редактирование, удаление), пагинация по 6 записей, валидация при создании и редактировании.
- **Комментарии** — модель `Comment`, привязана к новости и к пользователю; авторизованный пользователь может оставить комментарий, автор может изменить и удалить свой комментарий, модератор — любой.
- **Модерация комментариев** — новый комментарий сохраняется с `is_approved = false`, пользователь видит сообщение «Комментарий отправлен и ожидает модерации», а на странице новости выводятся только одобренные комментарии. Модератору в навигации доступна страница «Модерация» со списком непроверенных комментариев и кнопками «Принять» / «Отклонить» (отклонённый комментарий удаляется).
- **Уведомления на почту** — при создании новости всем модераторам отправляется письмо (`NewArticleMail`) с заголовком, описанием и ссылкой на новость.
- **Пуш-уведомления** — при создании новости всем посетителям, которые сейчас на сайте, показывается всплывающее окно со ссылкой на неё (событие `NewArticleEvent` → публичный канал `articles` в Pusher → Vue-компонент `App.vue` со слушателем Laravel Echo).
- **Уведомления в БД** — при создании новости всем читателям (кроме автора) сохраняется уведомление `NewArticleNotification` (канал `database`, таблица `notifications`). В шапке — выпадающий список «Уведомления» со счётчиком непрочитанных; клик по названию статьи открывает её и отмечает уведомление прочитанным.
- **Кеширование** — драйвер `database` (таблица `cache`). Страницы списка новостей кешируются на 10 минут (`Cache::remember`, ключ `articles.index.page.{N}`), страница новости вместе с одобренными комментариями — навсегда (`Cache::rememberForever`, ключ `articles.show.{id}`). Создание новости сбрасывает кеш всех страниц списка (`Cache::forget`), изменение и удаление — весь кеш (`Cache::flush`); одобрение, изменение и удаление комментария сбрасывают кеш его новости.
- **Статистика по расписанию** — посредник `LogArticleView` (алиас `log.article.view`, висит на роуте `articles.show`) сохраняет url каждого успешного просмотра новости в таблицу `article_views` (модель `ArticleView`). Команда `stats:daily` (`SendDailyStats`) считает просмотры за сегодня (всего и по каждой новости) и комментарии, добавленные сегодня, и отправляет модераторам письмо `DailyStatsMail`. В `routes/console.php` команда поставлена в планировщик с частотой `everyMinute`.
- **REST API** — новости и аутентификация доступны по `/api/*` в формате JSON (контроллеры в `app/Http/Controllers/API`), вход выдаёт Sanctum-токен. Подробнее — в разделе «REST API».
- **Роли и права доступа** — роли `moderator` и `reader`, разграничение прав через политику `ArticlePolicy` и шлюзы. Управление новостями и модерация комментариев доступны только модератору; отказ показывает страницу `403` с понятным текстом.
- **Регистрация и вход** — валидация форм, хеширование пароля, выдача Sanctum-токена при входе.
- **Выход** — удаление токенов, аннулирование сессии, обновление CSRF-токена.

## Структура проекта

```
.
├── app/
│   ├── Http/Controllers/
│   │   ├── API/                     # REST API: AuthController, ArticleController
│   │   ├── MainController.php       # главная, галерея, о нас, контакты
│   │   ├── ArticleController.php    # CRUD новостей (с проверкой прав)
│   │   ├── CommentController.php    # комментарии: добавление, редактирование, удаление, модерация
│   │   ├── NotificationController.php # переход по уведомлению с отметкой «прочитано»
│   │   └── AuthController.php       # регистрация, вход, выход
│   ├── Mail/
│   │   └── NewArticleMail.php       # письмо модераторам о новой статье
│   ├── Notifications/
│   │   └── NewArticleNotification.php # уведомление читателям о новой статье (database)
│   ├── Models/                      # Article, Comment, Role, User
│   ├── Policies/                    # ArticlePolicy
│   └── Providers/
│       └── AuthServiceProvider.php  # регистрация политик, Gate::before, шлюзы комментариев
├── bootstrap/
│   └── app.php                      # роутинг, обработка AccessDeniedHttpException → 403
├── database/
│   ├── factories/                   # ArticleFactory, CommentFactory, UserFactory
│   ├── migrations/                  # users, articles, sanctum, roles, comments, is_approved, notifications, article_views
│   └── seeders/
│       ├── DatabaseSeeder.php       # роли, модератор, читатели, 10 новостей с комментариями
│       ├── RoleSeeder.php           # роли moderator и reader
│       └── ModeratorSeeder.php      # пользователь-модератор
├── docker/
│   ├── nginx/default.conf           # конфиг nginx (gzip, fastcgi)
│   └── php/Dockerfile               # образ php-fpm
├── public/
│   ├── css/app.css
│   ├── data/items.json              # данные для главной страницы
│   └── images/
├── resources/views/
│   ├── layouts/app.blade.php        # общий макет
│   ├── errors/403.blade.php         # страница отказа в доступе
│   ├── auth/                        # формы входа и регистрации
│   ├── mail/new-article.blade.php   # шаблон письма о новой статье
│   └── pages/                       # главная, галерея, о нас, контакты, новости
│       └── comments/                # редактирование комментария, страница модерации
├── routes/
│   ├── web.php                      # роуты сайта
│   ├── api.php                      # REST API (/api/*)
│   └── console.php                  # команды и планировщик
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

Для отправки писем укажите почтовый ящик mail.ru и пароль для внешнего приложения (создаётся в настройках безопасности mail.ru). В `MAIL_MODERATOR_ADDRESS` — email, который получит пользователь-модератор из сидера; если оставить пустым, будет `moderator@example.com`:

```env
MAIL_USERNAME=you@mail.ru
MAIL_PASSWORD=пароль-для-внешнего-приложения
MAIL_MODERATOR_ADDRESS=moderator@mail.ru
```

Чтобы не отправлять настоящие письма, можно указать `MAIL_MAILER=log` — тогда письма будут записываться в `storage/logs/laravel.log`.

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

Сидер создаёт роли (`moderator`, `reader`), пользователя-модератора, трёх читателей и 10 новостей с комментариями (часть комментариев одобрена, часть ждёт модерации).

**6. Откройте сайт**

http://localhost:8080

Готовый аккаунт модератора из сидера:

| Email | Пароль |
|---|---|
| значение `MAIL_MODERATOR_ADDRESS` (по умолчанию `moderator@example.com`) | `moderator` |

Обычного пользователя (роль `reader`) можно создать на странице регистрации.

## Пуш-уведомления (Pusher)

1. Зарегистрируйтесь на [pusher.com](https://pusher.com), создайте приложение Channels (кластер `eu`) и скопируйте ключи в `.env`:

   ```env
   BROADCAST_CONNECTION=pusher
   PUSHER_APP_ID=...
   PUSHER_APP_KEY=...
   PUSHER_APP_SECRET=...
   PUSHER_APP_CLUSTER=eu
   ```

2. Сбросьте кеш конфигурации: `docker compose exec app php artisan config:clear`.
3. Соберите фронтенд на хосте (Node.js в контейнер не входит):

   ```bash
   npm install
   npm run build     # или npm run watch — пересборка при изменениях
   ```

   Ключи `VITE_PUSHER_*` вшиваются в JS при сборке, поэтому после изменения `.env` фронтенд нужно пересобрать.
4. Запустите очередь — событие реализует `ShouldBroadcast` и отправляется в Pusher через неё: `make queue-work`.
5. Откройте сайт в двух вкладках, в одной создайте новость — в обеих появится всплывающее окно.

Как устроено:

- `app/Events/NewArticleEvent.php` — событие с `ShouldBroadcast`; `broadcastOn()` возвращает публичный `Channel('articles')`, `broadcastWith()` — `id` и `title` статьи. Вызывается в `ArticleController@store`.
- `resources/js/bootstrap.js` — настройка Laravel Echo с драйвером Pusher.
- `resources/js/components/App.vue` — слушатель `Echo.channel('articles').listen('NewArticleEvent', ...)` и модальное окно, которое показывается только после получения данных. Монтируется в `<div id="app">` в `layouts/app.blade.php`.

## REST API

Роуты — в `routes/api.php`, контроллеры — в `app/Http/Controllers/API` (`AuthController`, `ArticleController`). Логика та же, что в веб-версии (проверка прав, валидация, кеш, уведомления), только вместо `view` и `redirect` возвращается JSON. Кеш у веба и API общий.

Защищённые роуты требуют заголовок `Authorization: Bearer <token>`; токен возвращает `POST /api/login`. Во все запросы добавляйте `Accept: application/json`.

| Метод | URL | Доступ | Ответ |
|---|---|---|---|
| POST | `/api/register` | все | `201`, `message` и `user` |
| POST | `/api/login` | все | `message`, `user`, `token` |
| GET | `/api/user` | с токеном | текущий пользователь с ролью |
| POST | `/api/logout` | с токеном | `message`, токены удаляются |
| GET | `/api/articles?page=N` | все | страница новостей с данными пагинации |
| GET | `/api/articles/{id}` | все | новость с одобренными комментариями |
| POST | `/api/articles` | модератор | `201`, созданная новость |
| PUT | `/api/articles/{id}` | модератор | изменённая новость |
| DELETE | `/api/articles/{id}` | модератор | `message` |

Ошибки тоже приходят в JSON: `401` — нет токена или он недействителен, `403` — нет прав (текст из политики), `404` — новость не найдена, `422` — ошибки валидации.

Для проверки импортируйте в Postman или Insomnia коллекцию `docs/my-site.postman_collection.json`. Запрос «Login» сам сохраняет токен в переменную `token`, а «Create» — id новости в `articleId`.

Пример через curl:

```bash
curl -s -X POST http://localhost:8080/api/login \
  -H 'Accept: application/json' -H 'Content-Type: application/json' \
  -d '{"email":"moderator@example.com","password":"moderator"}'

curl -s -X POST http://localhost:8080/api/articles \
  -H 'Accept: application/json' -H 'Content-Type: application/json' \
  -H 'Authorization: Bearer <token>' \
  -d '{"title":"Новость","description":"Текст"}'
```

## Роли и права доступа

В системе две роли (таблица `roles`, у пользователя — внешний ключ `role_id`):

| Роль | `name` | Права |
|---|---|---|
| Модератор | `moderator` | полный доступ: управление новостями, модерация, изменение и удаление любых комментариев, получает письма о новых новостях |
| Читатель | `reader` | просмотр новостей, добавление комментариев (после модерации), изменение и удаление своих комментариев |

Как это устроено:

- **`Gate::before`** в `AuthServiceProvider` срабатывает раньше всех политик и шлюзов: модератору разрешено всё. Для остальных решение передаётся дальше в политику или шлюз.
- **`ArticlePolicy`** для не-модераторов разрешает только просмотр, остальные действия возвращают `Response::deny(...)` с текстом причины.
- **Шлюз `add-comment`** разрешает оставлять комментарий любому авторизованному пользователю; гостю возвращается предложение войти.
- **Шлюзы `update-comment` и `delete-comment`** разрешают изменять и удалять комментарий только его автору.
- **Шлюз `moderate-comments`** всем отказывает — проходит только модератор через `Gate::before`. Им защищены страница модерации, кнопки «Принять» / «Отклонить» и пункт «Модерация» в навигации.
- Отказ (`AccessDeniedHttpException`) перехватывается в `bootstrap/app.php` и рендерит страницу `errors/403` с сообщением из `Response::deny()`.

## Модель данных и связи

| Модель | Связи |
|---|---|
| `User` | `belongsTo` Role, `hasMany` Comment |
| `Role` | `hasMany` User |
| `Article` | `hasMany` Comment |
| `Comment` | `belongsTo` Article, `belongsTo` User |

У комментария есть поле `is_approved` (boolean, по умолчанию `false`) — прошёл ли он модерацию. Оно не входит в `$fillable`, поэтому его нельзя подменить через форму.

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
| `make queue-work` | Запустить обработчик очереди |
| `make schedule-run` | Один раз выполнить задачи планировщика, срок которых наступил (`schedule:run`) |
| `make schedule-work` | Запустить планировщик в цикле: `schedule:run` каждую минуту |
| `make stats-send` | Отправить статистику модераторам сразу, без планировщика (`stats:daily`) |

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
| GET, PUT | `/comments/{comment}/edit`, `/comments/{comment}` | `comments.edit`, `comments.update` | автор или модератор |
| DELETE | `/comments/{comment}` | `comments.destroy` | автор или модератор |
| GET | `/comments/moderation` | `comments.moderation` | только модератор |
| PATCH | `/comments/{comment}/approve` | `comments.approve` | только модератор |
| DELETE | `/comments/{comment}/reject` | `comments.reject` | только модератор |
| GET | `/notifications/{id}/read` | `notifications.read` | авторизованные (только свои уведомления) |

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
Проверьте логи: `docker compose logs nginx`. Обычно причина — опечатка в `docker/nginx/default.conf`. Конфиг можно проверить командой `docker compose exec nginx nginx -t`.

**`could not find driver` при запуске artisan на хосте**
На хосте не установлено расширение `pdo_pgsql`. Проще выполнять все artisan-команды внутри контейнера: `docker compose exec app php artisan ...`.

**Ошибка `relation "..." does not exist`**
Не накачены миграции — выполните `make migration-up`.

**`could not translate host name "postgres"` при входе на сайт**
Контейнер PostgreSQL не запущен. Проверьте `docker compose ps` и логи `docker compose logs postgres`. Если в логах `No space left on device` — закончилось место на диске: освободите его (например, `docker builder prune`) и выполните `docker compose restart postgres`.

**Ошибка `500` при создании новости**
Не удалось отправить письмо модераторам — проверьте `MAIL_USERNAME` и `MAIL_PASSWORD` в `.env` или временно укажите `MAIL_MAILER=log`.

**Комментарии не появляются на странице новости**
Новые комментарии видны только после одобрения модератором на странице «Модерация».

**Страница `403` при создании/редактировании новостей**
Действие выполняется под обычным пользователем (роль `reader`). Управлять новостями может только модератор — войдите под аккаунтом модератора из сидера (пароль `moderator`) или назначьте своему пользователю `role_id` роли `moderator`.

## Автор

Зарубин Дмитрий Николаевич, группа 251-321
