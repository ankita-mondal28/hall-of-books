<?php
// Sets up everything the app needs. Every entry point (like public/index.php) loads this first.

declare(strict_types=1);

define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');
define('VIEW_PATH', ROOT_PATH . '/views');

// Loads classes on demand: App\Core\Database lives in app/Core/Database.php
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }

    $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
    $file = APP_PATH . '/' . $relative . '.php';

    if (is_file($file)) {
        require $file;
    }
});

require APP_PATH . '/Helpers/functions.php';

if (!is_file(APP_PATH . '/config.php')) {
    http_response_code(500);
    exit('Missing app/config.php. Copy app/config.example.php to app/config.php and edit it.');
}

date_default_timezone_set(config('app.timezone', 'UTC'));

if (config('app.debug')) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
}

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

// Anything we forgot to catch ends up here instead of a blank page
set_exception_handler(function (Throwable $error): void {
    error_log($error->getMessage());
    http_response_code(500);
    view('errors/500', [
        'message' => config('app.debug') ? $error->getMessage() : '',
    ]);
});
