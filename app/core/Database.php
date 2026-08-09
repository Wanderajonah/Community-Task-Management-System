<?php
declare(strict_types=1);

final class Database
{
    private static ?PDO $pdo = null;

    public static function connection(): PDO
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }
        $db = config('database');
        $socket = $db['unix_socket'] ?? '';
        $dsn = $socket
            ? "mysql:unix_socket={$socket};dbname={$db['database']};charset={$db['charset']}"
            : "mysql:host={$db['host']};port={$db['port']};dbname={$db['database']};charset={$db['charset']}";
        if ($socket && DIRECTORY_SEPARATOR === '\\') {
            $dsn = "mysql:host={$db['host']};port={$db['port']};dbname={$db['database']};charset={$db['charset']}";
        }
        self::$pdo = new PDO($dsn, $db['username'], $db['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        return self::$pdo;
    }
}
