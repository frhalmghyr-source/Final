<?php

declare(strict_types=1);

const APP_ROOT = __DIR__ . '/..';

require __DIR__ . '/functions.php';
require __DIR__ . '/Database.php';

spl_autoload_register(function (string $class): void {
    $file = APP_ROOT . '/classes/' . $class . '.php';

    if (is_file($file)) {
        require $file;
    }
});

date_default_timezone_set(config('timezone'));
ini_set('display_errors', '0');

set_exception_handler(function (Throwable $exception): void {
    error_log((string) $exception);

    while (ob_get_level() > 0) {
        ob_end_clean();
    }

    renderError(500, 'Something went wrong', 'The system could not complete your request. Please try again in a moment.');
});

session_name('food_ordering');
session_set_cookie_params([
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);
session_start();
ob_start();
