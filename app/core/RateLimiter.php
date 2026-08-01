<?php
declare(strict_types=1);

final class RateLimiter
{
    public static function hit(string $key, int $max, int $seconds): bool
    {
        $now = time();
        $bucket = Session::get('_rate_' . $key, ['start' => $now, 'count' => 0]);
        if (($now - $bucket['start']) > $seconds) {
            $bucket = ['start' => $now, 'count' => 0];
        }
        $bucket['count']++;
        Session::put('_rate_' . $key, $bucket);
        return $bucket['count'] <= $max;
    }
}
