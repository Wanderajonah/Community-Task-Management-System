<?php
declare(strict_types=1);

final class Notification extends Model
{
    public function forUser(int $userId): array
    {
        return $this->all('SELECT * FROM notifications WHERE user_id=? ORDER BY created_at DESC LIMIT 50', [$userId]);
    }

    public function unreadCount(int $userId): int
    {
        return (int)$this->first('SELECT COUNT(*) total FROM notifications WHERE user_id=? AND read_at IS NULL', [$userId])['total'];
    }

    public function create(int $userId, string $title, string $body, ?string $url = null): void
    {
        $this->query('INSERT INTO notifications (user_id,title,body,url,created_at) VALUES (?,?,?,?,NOW())', [$userId, $title, $body, $url]);
    }
}
