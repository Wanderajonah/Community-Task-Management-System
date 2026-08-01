<?php
declare(strict_types=1);

final class RoleMiddleware
{
    public static array $allowed = [];

    public static function handle(): void
    {
        AuthMiddleware::handle();
        if (self::$allowed && !has_role(self::$allowed)) {
            http_response_code(403);
            (new Controller())->view('errors/403', ['title' => 'Access denied']);
            exit;
        }
    }
}
