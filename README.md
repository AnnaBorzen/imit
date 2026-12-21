# IMIT — Faculty Web Portal

Web portal of the Institute of Mathematics and Information Technologies (IMIT):
public website, admin panel, journal editorial desk and a built-in chat.

**Laravel 11 · PHP 8.2 · MySQL 8 · Vue 3 + Vite · Bootstrap 5 · Laravel Reverb**

## Features

- **Public site** — main page, applicant / school-student / student pages, 7 department pages
  with paginated teacher lists, teacher catalogue with photos, info and contact pages.
- **Schedule** — PDF schedules (расписание занятий, графики комиссий, пересдач и сессий)
  with admin CRUD, the DNK class schedule and the intra-semester assessment table.
- **News** — feed imported from VK communities (`php artisan app:update-news-vk`).
- **DNK (short courses)** — sections, disciplines and an online application form.
- **Admin panel** (`/admin`, role `admin`) — teachers CRUD with photo upload, journal authors,
  schedule management, DNK sections and schedule, intra-semester assessment, info blocks.
- **Journal** (`/journalIMIT`) — public journal page, author self-registration,
  `author` / `redactor` cabinets: article submission, editing and review.
- **Chat** — one-to-one messages between authenticated users, broadcast via Reverb channel `chat.{user1}.{user2}`.

## Requirements

Docker is the only requirement for the containerised setup (Docker 24+ with Compose v2).
For a local install you need PHP >= 8.2 with `pdo_mysql` (plus `pdo_sqlite` to run the tests),
Composer 2, Node.js 20+ and MySQL 8.

## Quick start (Docker)

```bash
# 1. build and start app, nginx, mysql, reverb and the queue worker
make up                 # docker compose up -d --build

# 2. create the schema and load reference + demo data
make fresh              # docker compose exec app php artisan migrate:fresh --seed --force

# 3. build frontend assets (npm ci && npm run build inside node:22-alpine)
make assets             # docker compose run --rm assets
```

Open <http://localhost:8000>.

The first `make up` installs Composer dependencies, creates `.env` (from `.env.example`)
and generates `APP_KEY` automatically — see `docker/php/entrypoint.sh`.

| Service | Address / port | Notes |
| --- | --- | --- |
| `nginx` + `app` (php-fpm) | <http://localhost:8000> | the application itself |
| `mysql` 8.4 | `localhost:3307` | database `imit`, user `imit`, password `secret` |
| `reverb` | <http://localhost:8081> | websockets for the chat (`REVERB_HOST=reverb` inside the network) |
| `queue` | — | `php artisan queue:work` |
| `assets` | — | one-off container, profile `tools` (`make assets`) |

Useful commands:

```bash
make ps                 # container status
make logs               # follow logs
make migrate            # run pending migrations
make seed               # run seeders
make admin              # create the default /admin administrator (asks for the password)
make test               # php artisan test (SQLite in memory)
make shell              # bash inside the app container
make down               # stop the stack (database volume is kept)
make down-v             # stop the stack and drop the database volume
```

Demo accounts (password `password` for all of them):

| Login | E-mail | Role | Where |
| --- | --- | --- | --- |
| `admin` | `admin@imit.local` | `admin` | `/login` → `/admin` |
| `author` | `author@imit.local` | `author` | `/journalIMIT/login` → `/journal` |
| `redactor` | `redactor@imit.local` | `redactor` | `/journalIMIT/login` → `/journal` |

The administrator of the `/admin` panel is created by `DefaultAdminSeeder` (called from
`AdminUserSeeder`, so `make fresh` creates it too) from `ADMIN_LOGIN`, `ADMIN_EMAIL` and
`ADMIN_PASSWORD` in `.env`; empty values fall back to `admin` / `admin@imit.local` / `password`.
To create an administrator on an existing database — including a production one, where the demo
password is refused and `ADMIN_PASSWORD` is required — use the command:

```bash
make admin                                   # inside Docker; asks for the password (or generates one)
php artisan app:create-admin                 # login/e-mail/password from ADMIN_* in .env
php artisan app:create-admin boss --email=boss@example.com --password='Str0ngPass'
php artisan app:create-admin boss --email=boss@example.com --password='Str0ngPass' --force   # reset
php artisan db:seed --class=DefaultAdminSeeder --force    # admin only, no demo accounts
```

Without `--password` (and with an empty `ADMIN_PASSWORD`) the command asks for the password in a
terminal, or prints a generated 16-character password once when there is no terminal. The
administrator signs in at `/login` with the login (`name`) and the password.

A user has exactly one role from the `App\Enums\UserRole` enum: `admin` (only `/admin`),
`author` (`/journal` with own articles) or `redactor` (`/journal` plus `/journal/all`). The role
lives in `users.role` and has no default value, the login (`users.name`) is unique; there is no
separate `admins` table or `admin` guard — an administrator is simply a user with the `admin` role.

The chat uses Laravel Reverb. `docker-compose.yml` provides development keys
(`REVERB_APP_ID=539200`, `REVERB_APP_KEY=imit-dev-key`, `REVERB_APP_SECRET=imit-dev-secret`);
override them with real values (for example by exporting `REVERB_APP_*` before `make up`
or by putting them into `.env` and rebuilding assets with `make assets`).

## Local installation (without Docker)

```bash
composer install
cp .env.example .env
php artisan key:generate

# 1. create a MySQL database and set DB_* in .env
# 2. then:
php artisan migrate --seed
php artisan storage:link      # teacher photos live in storage/app/public/images
npm install
npm run build                 # or `npm run dev` for HMR

php artisan serve             # http://localhost:8000
php artisan reverb:start      # websockets for the chat (http://localhost:8080)
```

## Database and seeders

The schema is fully reproducible from migrations (`php artisan migrate:fresh --seed`):

- reference data — `departments`, `positions`, `academic_degress`, `discipline`,
  `type_schedule`, `journal_status`, `types_of_publications`;
- study process — `teacher`, `general_schedule`, `intra_semester_assessment`,
  `dnk_section`, `dnk_discipline`, `dnk_schedule`, `dnk_application`, `dnk_application_discipline`;
- journal — `authors`, `articles`;
- news and content — `news`, `groups_vk`, `gallery`, `images`, `docs_vk`, `doc_vk`;
- misc — `users` (roles `admin` / `redactor` / `author`, see `App\Enums\UserRole`),
  `info_block`, `chat_messages`.

Seeders:

- `ReferenceDataSeeder` — dictionaries with fixed IDs, because part of the code relies on them
  (departments 2–7 are used by the department routes, `type_schedule` 1–4 by the student page);
- `DefaultAdminSeeder` — the `/admin` administrator from `ADMIN_LOGIN` / `ADMIN_EMAIL` /
  `ADMIN_PASSWORD` (no demo data; refuses the demo password when `APP_ENV=production`);
- `AdminUserSeeder` — calls `DefaultAdminSeeder` and adds the demo accounts `author` / `redactor`
  with their `authors` profiles;
- `DemoContentSeeder` — 13 teachers, DNK section with schedule, info blocks, intra-semester
  assessment, 4 news items, 3 journal articles and 4 PDF schedules (demo PDFs are generated in
  `storage/app/public`).

## Tests

```bash
php artisan test        # or `make test` inside Docker
```

The suite uses SQLite in memory (`phpunit.xml`), so `pdo_sqlite` must be installed.
It covers the schema (`MigrationsTest`), rollback of every migration (`MigrationRollbackTest`),
the seeders (`SeedersTest`) and the administrator creation (`AdminCreationTest`:
`app:create-admin`, `DefaultAdminSeeder`, signing in to `/admin`). The role model is tested by
`UserRoleTest` (enum values and labels), `UserRoleModelTest` (enum cast, `hasRole()` and the
`User` helpers), `RoleSchemaTest` and `RoleMigrationTest` (no `admins` table, no
`authors.is_redactor`, unique `users.name`, no default role, legacy `role = "user"` becomes
`author`), `RoleAccessTest` (access matrix for `/admin`, `/journal`, `/journal/all`) and
`RoleLoginTest` (separate admin and journal logins, identical error, throttling).

## Roadmap / known limitations

- **Schedule generator** — the unfinished group/schedule generator (group schedule tables,
  Word export via `phpoffice/phpword`, admin "weekdays / type of discipline" screens) was removed:
  it never worked (missing models, no `GeneralSchedule::getGroups()`, stub views). Schedules are
  managed as PDF files through `/admin/schedule` and `general_schedule`. The `phpoffice/phpword`
  dependency can be dropped for the same reason.
- **Legacy typos** — `authors.departament_id` and `academic_degress` keep their historical
  spelling; renaming them is a separate refactor.
- **VK integration** — `php artisan app:update-news-vk` needs a valid `VK_GROUP_ACCESS_TOKEN`.
  The token that used to be hardcoded was committed to the repository and must be revoked in the
  VK community settings; the service reads `config('services.vk_token')` now.
- **Journal search** — the public journal page searches by `title_ru` only.

