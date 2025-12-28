<?php
declare(strict_types=1);

namespace App\Utils;

final class Helpers
{
    public static function basePath(): string
    {
        // Si el projecte és /projecte, retornarà "/projecte"
        // Important per generar URLs correctes a XAMPP.
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
        $base = str_replace('\\', '/', dirname($scriptName)); // ex: /projecte/public
        if (str_ends_with($base, '/public')) {
            $base = substr($base, 0, -strlen('/public'));
            if ($base === '') $base = '/';
        }
        return $base === '/' ? '' : $base;
    }

    public static function url(string $path = '/'): string
    {
        $path = '/' . ltrim($path, '/');
        return self::basePath() . $path;
    }

    public static function redirect(string $to): void
    {
        header('Location: ' . self::url($to));
        exit;
    }

    public static function csrfToken(): string
    {
        // Lògica “complexa”: guardem un token aleatori a sessió i el reutilitzem
        // per a formularis; el valorem després al POST.
        $token = Session::get('_csrf');
        if (!is_string($token) || $token === '') {
            $token = bin2hex(random_bytes(32));
            Session::set('_csrf', $token);
        }
        return $token;
    }

    public static function csrfCheck(?string $tokenFromRequest): bool
    {
        $token = Session::get('_csrf');
        if (!is_string($token) || !is_string($tokenFromRequest)) {
            return false;
        }
        // hash_equals evita timing attacks comparant tokens
        return hash_equals($token, $tokenFromRequest);
    }

    public static function e(string $value): string
        {
            return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
        }
        public static function slugify(string $text): string
    {
        $text = strtolower(trim($text));
        $text = iconv('UTF-8', 'ASCII//TRANSLIT', $text);
        $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
        return trim($text, '-');
    }

    public static function excerpt(string $html, int $len = 180): string
    {
        $plain = strip_tags($html);
        return mb_strlen($plain) > $len ? mb_substr($plain, 0, $len) . '…' : $plain;
    }
}
