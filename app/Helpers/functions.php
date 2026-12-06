<?php
// Small helper functions used all over the app.

declare(strict_types=1);

/**
 * Reads a value from app/config.php using dots, like config('db.host').
 */
function config(string $key, mixed $default = null): mixed
{
    static $items = null;

    if ($items === null) {
        $file = APP_PATH . '/config.php';
        $items = is_file($file) ? require $file : [];
    }

    $value = $items;
    foreach (explode('.', $key) as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) {
            return $default;
        }
        $value = $value[$part];
    }

    return $value;
}

/**
 * Makes text safe to print inside HTML.
 * Use it on anything that came from a user or from the database.
 */
function e(?string $text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

/**
 * Builds a link that works wherever the site is installed: url('books') or url('css/app.css')
 */
function url(string $path = ''): string
{
    return rtrim((string) config('app.base_path', ''), '/') . '/' . ltrim($path, '/');
}

/**
 * Link to a file inside public/ with its last-changed time on the end, like css/app.css?v=1765000000.
 * Browsers then fetch the new version as soon as the file changes instead of showing an old copy.
 */
function asset(string $path): string
{
    $file = ROOT_PATH . '/public/' . ltrim($path, '/');
    $version = is_file($file) ? filemtime($file) : 0;

    return url($path) . '?v=' . $version;
}

/**
 * Sends the browser to another page of the site and stops the script.
 */
function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

/**
 * Loads a page from the views folder. view('home', ['stats' => $stats])
 * Every key in the array becomes a variable inside the view.
 */
function view(string $name, array $data = []): void
{
    $file = VIEW_PATH . '/' . $name . '.php';

    if (!is_file($file)) {
        throw new RuntimeException('View not found: ' . $name);
    }

    extract($data, EXTR_SKIP);
    require $file;
}
