<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Stops other websites from submitting our forms on a signed-in person's behalf.
 * Put <?= \App\Core\Csrf::field() ?> inside every POST form, then call Csrf::validate()
 * at the top of the controller method that handles it.
 */
class Csrf
{
    public static function token(): string
    {
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf'];
    }

    /** The hidden input that goes inside a form. */
    public static function field(): string
    {
        return '<input type="hidden" name="_token" value="' . e(self::token()) . '">';
    }

    public static function verify(?string $token): bool
    {
        return is_string($token)
            && isset($_SESSION['csrf'])
            && hash_equals($_SESSION['csrf'], $token);
    }

    /** Stops the request with an error page if the token is missing or wrong. */
    public static function validate(): void
    {
        if (self::verify($_POST['_token'] ?? null)) {
            return;
        }

        http_response_code(419);
        view('errors/message', [
            'code'    => 419,
            'heading' => 'This form has expired',
            'text'    => 'For your safety the form is only valid for a while. Go back, reload the page and try again.',
        ]);
        exit;
    }
}
