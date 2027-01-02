<?php

declare(strict_types=1);

function config(string $key): mixed
{
    static $settings = null;
    $settings ??= require APP_ROOT . '/config/config.php';

    return $settings[$key];
}

function e(string|int|float|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string
{
    static $base = null;

    if ($base === null) {
        $root = realpath(APP_ROOT);
        $script = realpath($_SERVER['SCRIPT_FILENAME']);
        $relative = str_replace('\\', '/', substr($script, strlen($root) + 1));
        $base = substr($_SERVER['SCRIPT_NAME'], 0, -strlen($relative));
    }

    return $base . $path;
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

function toCents(string|float $amount): int
{
    return (int) round((float) $amount * 100);
}

function fromCents(int $cents): string
{
    return number_format($cents / 100, 2, '.', '');
}

function money(string|float $amount): string
{
    return config('currency') . number_format((float) $amount, 2);
}

function formatDate(string $date): string
{
    return date('d M Y, H:i', strtotime($date));
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function takeFlashes(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);

    return $messages;
}

function csrfToken(): string
{
    $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));

    return $_SESSION['csrf_token'];
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

function isPost(): bool
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

function requireValidCsrf(): void
{
    if (!hash_equals(csrfToken(), postString('csrf_token'))) {
        renderError(403, 'Form expired', 'Your form has expired. Please go back, refresh the page, and try again.');
    }
}

function postString(string $key): string
{
    $value = $_POST[$key] ?? '';

    return is_string($value) ? $value : '';
}

function postInt(string $key): ?int
{
    $value = filter_var(postString($key), FILTER_VALIDATE_INT);

    return $value === false ? null : $value;
}

function queryInt(string $key): ?int
{
    $value = filter_var($_GET[$key] ?? '', FILTER_VALIDATE_INT);

    return $value === false ? null : $value;
}

function currentUser(): ?User
{
    static $user = null;
    static $loaded = false;

    if (!$loaded) {
        $loaded = true;
        $user = isset($_SESSION['user_id']) ? User::findById($_SESSION['user_id']) : null;
    }

    return $user;
}

function requireRole(string ...$roles): User
{
    $user = currentUser();

    if ($user === null) {
        flash('error', 'Please log in to continue.');
        redirect('login.php');
    }

    if (!in_array($user->role, $roles, true)) {
        renderError(403, 'Access denied', 'Your account does not have permission to open this page.');
    }

    return $user;
}

function homePathFor(User $user): string
{
    return $user->role === User::ROLE_CUSTOMER ? 'index.php' : 'staff/orders.php';
}

function statusBadge(string $status): string
{
    return '<span class="badge badge-' . e(strtolower($status)) . '">' . e($status) . '</span>';
}

function renderError(int $code, string $title, string $message): never
{
    http_response_code($code);
    require __DIR__ . '/error_page.php';
    exit;
}
