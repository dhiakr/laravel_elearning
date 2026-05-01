# LearnBridge E-Learning Migration Project

This workspace contains two applications that share one MySQL database:

- `native_php/` is the working native PHP e-learning app.
- `laravel_app/` is the Laravel migration target for the course catalog, enrollment, lesson progress, and dashboard.

The database tables are intentionally framework-neutral so you can migrate feature by feature instead of rewriting everything at once.

## Features

- Student registration and login in native PHP.
- Course catalog with lessons.
- Course enrollment.
- Lesson progress tracking.
- Instructor/admin course management in native PHP.
- Laravel Eloquent models, routes, controllers, migrations, and Blade views using the same tables.

## Database

Create and seed the shared database:

```powershell
mysql -u root -p < native_php/database/schema.sql
mysql -u root -p < native_php/database/seed.sql
```

Seed accounts:

| Role | Email | Password |
| --- | --- | --- |
| Admin | `admin@example.com` | `password` |
| Instructor | `instructor@example.com` | `password` |
| Student | `student@example.com` | `password` |

## Native PHP

Configure database values in `native_php/config/config.php`, or set these environment variables:

```powershell
$env:DB_HOST="127.0.0.1"
$env:DB_PORT="3306"
$env:DB_DATABASE="learnbridge"
$env:DB_USERNAME="root"
$env:DB_PASSWORD=""
```

Run it with PHP's built-in server:

```powershell
cd native_php/public
php -S 127.0.0.1:8000
```

Open `http://127.0.0.1:8000`.

## Laravel

The Laravel folder targets Laravel 13 and PHP 8.3+. After PHP and Composer are installed:

```powershell
cd laravel_app
composer install
copy .env.example .env
php artisan key:generate
php artisan serve --port=8001
```

Open `http://127.0.0.1:8001`.

The Laravel pages use the first seeded student by default. To test another student, pass `?user_id=3` on the dashboard or course detail page.

## Migration Approach

1. Keep `native_php/database/schema.sql` as the current source of truth while the native app is live.
2. Move read-heavy pages first, such as course catalog and dashboard, into Laravel.
3. Move writes next, such as enrollments and lesson progress.
4. Replace native login with Laravel auth after all session-sensitive features are migrated.
5. Once Laravel owns the app, convert `schema.sql` changes into normal Laravel migrations only.

## Local Tooling Note

This machine did not have `php`, `composer`, or `mysql` available on PATH during scaffolding, so runtime verification could not be executed here.
