# Native PHP App

This folder is the current working e-learning application.

## Structure

- `public/index.php` is the front controller and route switch.
- `src/Database.php` owns the PDO connection.
- `src/Auth.php` owns registration, login, logout, and role checks.
- `views/` contains reusable PHP templates.
- `database/schema.sql` and `database/seed.sql` create the shared MySQL data model.

## Run

```powershell
mysql -u root -p < database/schema.sql
mysql -u root -p < database/seed.sql
cd public
php -S 127.0.0.1:8000
```

Open `http://127.0.0.1:8000`.

## Routes

- `?route=home`
- `?route=courses`
- `?route=course&slug=php-native-foundations`
- `?route=dashboard`
- `?route=admin/courses`
- `?route=login`
- `?route=register`
