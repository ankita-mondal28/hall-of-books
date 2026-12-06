<?php

declare(strict_types=1);

namespace App\Core;

/**
 * Everything to do with who is signed in.
 * The signed-in person is kept in $_SESSION['user'] as [id, name, email, role].
 */
class Auth
{
    private const MAX_FAILS    = 5;
    private const LOCK_SECONDS = 60;

    // Checked against when the email doesn't exist, so a wrong email takes as long to
    // reject as a wrong password and nobody can use the timing to guess who has an account.
    private const DUMMY_HASH = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function isAdmin(): bool
    {
        return (self::user()['role'] ?? '') === 'admin';
    }

    /** Sends visitors who aren't signed in to the login page. */
    public static function requireLogin(): void
    {
        if (!self::check()) {
            redirect('login');
        }
    }

    /** Only librarians (admins) may continue. Viewers see a 403 page. */
    public static function requireAdmin(): void
    {
        self::requireLogin();

        if (!self::isAdmin()) {
            http_response_code(403);
            view('errors/message', [
                'code'    => 403,
                'heading' => 'Librarians only',
                'text'    => 'Your account can look around but not change anything. Ask a librarian if you need access.',
            ]);
            exit;
        }
    }

    /** How many seconds are left before this browser may try to sign in again. */
    public static function secondsLocked(): int
    {
        return max(0, (int) ($_SESSION['login_locked_until'] ?? 0) - time());
    }

    /** Checks the email and password. On success the person is signed in and true is returned. */
    public static function attempt(string $email, string $password): bool
    {
        $user = Database::fetchOne(
            'SELECT id, name, email, password_hash, role FROM users WHERE email = ?',
            [$email]
        );

        $valid = password_verify($password, $user['password_hash'] ?? self::DUMMY_HASH) && $user !== null;

        if (!$valid) {
            self::recordFailure();
            return false;
        }

        // A fresh session id stops anyone from reusing an id they planted before sign-in
        session_regenerate_id(true);
        unset($_SESSION['login_fails'], $_SESSION['login_locked_until']);

        $_SESSION['user'] = [
            'id'    => (int) $user['id'],
            'name'  => $user['name'],
            'email' => $user['email'],
            'role'  => $user['role'],
        ];

        // If PHP later gets a stronger default algorithm, old hashes are upgraded here
        if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
            Database::run(
                'UPDATE users SET password_hash = ? WHERE id = ?',
                [password_hash($password, PASSWORD_DEFAULT), $user['id']]
            );
        }

        self::log((int) $user['id'], 'login', $user['name'] . ' signed in');

        return true;
    }

    public static function logout(): void
    {
        $user = self::user();
        if ($user !== null) {
            self::log($user['id'], 'logout', $user['name'] . ' signed out');
        }

        $_SESSION = [];
        session_regenerate_id(true);
        $_SESSION['notice'] = 'You have been signed out.';
    }

    private static function recordFailure(): void
    {
        $_SESSION['login_fails'] = ($_SESSION['login_fails'] ?? 0) + 1;

        if ($_SESSION['login_fails'] >= self::MAX_FAILS) {
            $_SESSION['login_locked_until'] = time() + self::LOCK_SECONDS;
            $_SESSION['login_fails'] = 0;
        }
    }

    private static function log(int $userId, string $action, string $details): void
    {
        Database::run(
            'INSERT INTO activity_log (user_id, action, entity, entity_id, details) VALUES (?, ?, ?, ?, ?)',
            [$userId, $action, 'user', $userId, $details]
        );
    }
}
