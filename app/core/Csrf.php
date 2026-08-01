<?php
declare(strict_types=1);

final class Csrf
{
    public static function token(): string
    {
        if (!Session::get('_csrf')) {
            Session::put('_csrf', bin2hex(random_bytes(32)));
        }
        return Session::get('_csrf');
    }

    public static function verify(): void
    {
        $token = $_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        if (!$token || !hash_equals((string)Session::get('_csrf'), (string)$token)) {
            http_response_code(419);
            exit('Invalid CSRF token');
        }
    }
}
