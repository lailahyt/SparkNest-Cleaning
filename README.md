# SparkNest Cleaning

A concept project: a small cleaning-service website where visitors request a quote, and the owner manages those requests in one place. All names, reviews and images are fictional.

**Stack:** Laravel 13 · MySQL · Tailwind CSS 4 · Vite · plain CSS + Intersection Observer for animation (no extra libraries).

## Features

**Visitors**
- One-page site: hero, services, why us, how it works, quote form, sample reviews.
- Quote form with server-side validation. Only active services can be chosen.
- Light animations that respect `prefers-reduced-motion` and keep the content visible if JavaScript fails.

**Admin** (single account, no registration)
- Login, logout and a login rate limit.
- Request list: newest first, 10 per page, live search by name or email, filters by status and service (all usable together), *New* / *Replied* status, bulk status change.
- Service management: add, edit, upload an image, activate or deactivate. Nothing is deleted, so old requests always stay.
- Mobile-friendly layout with bottom navigation.
- Email to the owner for every new request. If the email fails, the request is still saved and the visitor still sees the success message.

## Requirements

PHP 8.3+, Composer, Node.js (LTS), MySQL (e.g. Laragon), and [Mailpit](https://mailpit.axllent.org) to see the notification emails.

## Setup

```bash
composer install
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate
```

In `.env`, create an empty MySQL database named `sparknest` (or change `DB_DATABASE`), then set the admin login. The password is never stored in the code:

```
ADMIN_EMAIL=admin@sparknest.test
ADMIN_PASSWORD=choose-a-strong-password
OWNER_EMAIL=owner@sparknest.test
```

```bash
php artisan migrate --seed    # tables, 3 services, 1 admin account
php artisan storage:link      # makes uploaded service images visible
npm install
npm run dev                   # or: npm run build
php artisan serve
```

Open <http://localhost:8000> and the admin at <http://localhost:8000/admin/login>.

## Testing emails

Start Mailpit (SMTP `127.0.0.1:1025`, inbox at <http://localhost:8025>). Submit the form and the email appears there. Stop Mailpit and submit again: the request is still saved.

## Automated tests

```bash
php artisan test
```

Tests use an in-memory SQLite database (the `pdo_sqlite` PHP extension must be enabled) and never touch your MySQL data. They cover the quote form, the admin login and the request search and filters.

## Notes

- Admin pages are marked `noindex`.
- Quote form and login are rate limited.
- Service images accept JPG, PNG and WebP up to 2 MB.
