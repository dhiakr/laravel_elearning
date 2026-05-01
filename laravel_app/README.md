# Laravel Migration Target

This folder contains the Laravel part of the e-learning migration. It shares the native PHP MySQL tables and implements:

- Course catalog.
- Course detail page.
- Student dashboard.
- Enrollment writes.
- Lesson progress writes.

## Setup

```powershell
composer install
copy .env.example .env
php artisan key:generate
php artisan serve --port=8001
```

If you already imported `native_php/database/schema.sql`, do not need to run migrations. If you want Laravel to create the schema in an empty database, run:

```powershell
php artisan migrate
```

## Shared Database

Use the same `.env` database values as the native PHP app:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=learnbridge
DB_USERNAME=root
DB_PASSWORD=
```

## Current Auth Boundary

Laravel currently uses a demo student resolver because the native PHP session and Laravel session are different systems. It selects the first `student` user or accepts `?user_id=3`.

When you migrate authentication, update the controllers to use `auth()->user()` and configure the Laravel `User` model to authenticate against the existing `password_hash` column.
