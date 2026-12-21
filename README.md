# IMIT — Faculty Web Portal

Web portal of the Institute of Mathematics and Information Technologies (IMIT):
public website, admin panel, journal editorial desk and a built-in chat.

**Laravel 11 · PHP 8.2 · MySQL 8 · Vue 3 + Vite · Bootstrap 5 · Laravel Reverb**

## Features

- **Public site** — main page, applicant / school-student / student pages, 7 department pages
  with paginated teacher lists, teacher catalogue with photos, info and contact pages.
- **Schedule** — browsing by group/teacher and export to `.docx` (PHPWord).
- **News** — feed imported from VK communities (`php artisan app:update-news-vk`).
- **DNK (short courses)** — sections, disciplines and an online application form.
- **Admin panel** (`/admin`, role `admin`) — teachers CRUD with photo upload, journal authors,
  schedule management (general / group / generation), DNK sections, intra-semester assessment, info blocks.
- **Journal** (`/journalIMIT`) — public journal page, author self-registration,
  `author` / `redactor` cabinets: article submission, editing and review.
- **Chat** — one-to-one messages between authenticated users, broadcast via Reverb channel `chat.{user1}.{user2}`.

## Requirements

- PHP >= 8.2 with `pdo_mysql`, `mbstring`, `xml`/`dom`, `curl`, `gd` (or `imagick`), `zip`, `intl`, `fileinfo`
- Composer 2, Node.js 18+, MySQL 8 (Redis optional — cache/queue)

## Installation

```bash
git clone <repo-url> imit && cd imit

composer install
cp .env.example .env
php artisan key:generate

# 1. create a database and set credentials in .env (DB_*)
# 2. then:
php artisan migrate --seed
php artisan storage:link      # teacher photos live in storage/app/public/images
npm install
npm run build                 # or `npm run dev` for HMR

php artisan serve             # http://localhost:8000
