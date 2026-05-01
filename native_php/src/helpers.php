<?php

function app_config(?string $key = null, mixed $default = null): mixed
{
    static $config = null;
    $config ??= require __DIR__ . '/../config/config.php';

    if ($key === null) {
        return $config;
    }

    return $config[$key] ?? $default;
}

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function url(string $route = 'home', array $params = []): string
{
    $params = array_merge(['route' => $route], $params);
    $base = rtrim((string) app_config('base_url', ''), '/');

    return $base . '/index.php?' . http_build_query($params);
}

function redirect(string $route, array $params = []): never
{
    header('Location: ' . url($route, $params));
    exit;
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }

    $message = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);

    return $message;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        http_response_code(419);
        exit('Invalid CSRF token.');
    }
}

function render(string $view, array $data = []): void
{
    extract($data, EXTR_SKIP);
    $viewPath = __DIR__ . '/../views/' . $view . '.php';

    if (!is_file($viewPath)) {
        http_response_code(500);
        exit('View not found.');
    }

    include __DIR__ . '/../views/partials/header.php';
    include $viewPath;
    include __DIR__ . '/../views/partials/footer.php';
}

function slugify(string $value): string
{
    $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $value), '-'));

    return $slug !== '' ? $slug : bin2hex(random_bytes(4));
}
