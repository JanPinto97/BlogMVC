<?php
declare(strict_types=1);

namespace App\Utils;

final class Flash
{
    public static function add(string $type, string $message): void
    {
        $flash = Session::get('_flash', []);
        $flash[] = ['type' => $type, 'message' => $message];
        Session::set('_flash', $flash);
    }

    public static function all(): array
    {
        $flash = Session::get('_flash', []);
        Session::remove('_flash'); // es consumeix un cop (flash real)
        return $flash;
    }
}
