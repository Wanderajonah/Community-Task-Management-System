<?php
declare(strict_types=1);

final class Logger
{
    public static function error(string $message, array $context = []): void
    {
        $dir = BASE_PATH . '/storage/logs';
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        $line = '[' . date('c') . '] ' . $message . ' ' . json_encode($context, JSON_UNESCAPED_SLASHES) . PHP_EOL;
        @file_put_contents($dir . '/app.log', $line, FILE_APPEND);
    }
}
