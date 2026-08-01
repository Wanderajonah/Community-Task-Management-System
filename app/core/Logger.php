<?php
declare(strict_types=1);

final class Logger
{
    public static function error(string $message, array $context = []): void
    {
        $line = '[' . date('c') . '] ' . $message . ' ' . json_encode($context, JSON_UNESCAPED_SLASHES) . PHP_EOL;
        file_put_contents(BASE_PATH . '/storage/logs/app.log', $line, FILE_APPEND);
    }
}
