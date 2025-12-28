<?php
declare(strict_types=1);

namespace App\Utils;

final class Session
{
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            // Millores bàsiques de seguretat de sessió
            ini_set('session.use_strict_mode', '1');
            ini_set('session.cookie_httponly', '1');
            // En local potser no tens HTTPS, per tant secure=0
            // ini_set('session.cookie_secure', '1');

            session_start();
        }
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return $_SESSION[$key] ?? $default;
    }

    public static function set(string $key, mixed $value): void
    {
        $_SESSION[$key] = $value;
    }

    public static function remove(string $key): void
    {
        unset($_SESSION[$key]);
    }

    public static function regenerate(): void
    {
        // Regenera ID per evitar session fixation després de login
        session_regenerate_id(true);
    }

    public static function destroy(): void
    {
        $_SESSION = [];
        if (session_id() !== '') {
            session_destroy();
        }
    }
}
