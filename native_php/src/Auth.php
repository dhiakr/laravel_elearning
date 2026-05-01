<?php

final class Auth
{
    public static function user(): ?array
    {
        if (empty($_SESSION['user_id'])) {
            return null;
        }

        $user = Database::query(
            'SELECT id, name, email, role, created_at FROM users WHERE id = ? LIMIT 1',
            [$_SESSION['user_id']]
        )->fetch();

        if (!$user) {
            unset($_SESSION['user_id']);
            return null;
        }

        return $user;
    }

    public static function attempt(string $email, string $password): bool
    {
        $user = Database::query(
            'SELECT id, password_hash FROM users WHERE email = ? LIMIT 1',
            [strtolower(trim($email))]
        )->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            return false;
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];

        return true;
    }

    public static function register(string $name, string $email, string $password): int
    {
        Database::query(
            'INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)',
            [
                trim($name),
                strtolower(trim($email)),
                password_hash($password, PASSWORD_DEFAULT),
                'student',
            ]
        );

        return (int) Database::connection()->lastInsertId();
    }

    public static function loginById(int $userId): void
    {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $userId;
    }

    public static function logout(): void
    {
        unset($_SESSION['user_id']);
        session_regenerate_id(true);
    }

    public static function requireLogin(): array
    {
        $user = self::user();
        if (!$user) {
            flash('error', 'Please sign in first.');
            redirect('login');
        }

        return $user;
    }

    public static function requireInstructor(): array
    {
        $user = self::requireLogin();
        if (!in_array($user['role'], ['admin', 'instructor'], true)) {
            http_response_code(403);
            exit('Forbidden.');
        }

        return $user;
    }
}
