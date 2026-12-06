<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Csrf;

class AuthController
{
    public function showLogin(): void
    {
        if (Auth::check()) {
            redirect('/');
        }

        view('auth/login', ['error' => null, 'email' => '']);
    }

    public function login(): void
    {
        Csrf::validate();

        $email    = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');

        $wait = Auth::secondsLocked();
        if ($wait > 0) {
            $this->fail($this->lockedMessage($wait), $email, 429);
            return;
        }

        if ($email === '' || $password === '') {
            $this->fail('Enter your email and your password.', $email, 422);
            return;
        }

        if (Auth::attempt($email, $password)) {
            redirect('/');
        }

        // That attempt may have been the one that triggered the lock
        $wait = Auth::secondsLocked();
        $message = $wait > 0
            ? $this->lockedMessage($wait)
            : "That email and password don't match. Please try again.";

        $this->fail($message, $email, 401);
    }

    public function logout(): void
    {
        Csrf::validate();
        Auth::logout();

        redirect('login');
    }

    private function fail(string $error, string $email, int $status): void
    {
        http_response_code($status);
        view('auth/login', ['error' => $error, 'email' => $email]);
    }

    private function lockedMessage(int $seconds): string
    {
        return "Too many attempts. Please wait {$seconds} seconds and try again.";
    }
}
