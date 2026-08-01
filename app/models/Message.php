<?php
declare(strict_types=1);

final class Message extends Model
{
    public function conversations(int $userId): array
    {
        return $this->all('SELECT c.*, t.title task_title,
            CASE WHEN c.client_id=? THEN w.name ELSE u.name END other_name
            FROM conversations c JOIN tasks t ON t.id=c.task_id JOIN users u ON u.id=c.client_id JOIN users w ON w.id=c.worker_id
            WHERE c.client_id=? OR c.worker_id=? ORDER BY c.updated_at DESC', [$userId, $userId, $userId]);
    }

    public function messages(int $conversationId): array
    {
        $this->query('UPDATE messages SET read_at=NOW() WHERE conversation_id=? AND sender_id<>?', [$conversationId, auth()['id'] ?? 0]);
        return $this->all('SELECT m.*,u.name sender FROM messages m JOIN users u ON u.id=m.sender_id WHERE conversation_id=? ORDER BY m.created_at', [$conversationId]);
    }

    public function send(int $conversationId, int $senderId, string $body): void
    {
        $this->query('INSERT INTO messages (conversation_id,sender_id,body,created_at) VALUES (?,?,?,NOW())', [$conversationId, $senderId, $body]);
        $this->query('UPDATE conversations SET updated_at=NOW() WHERE id=?', [$conversationId]);
    }

    public function ensure(int $taskId, int $clientId, int $workerId): int
    {
        $row = $this->first('SELECT id FROM conversations WHERE task_id=? AND client_id=? AND worker_id=?', [$taskId, $clientId, $workerId]);
        if ($row) {
            return (int)$row['id'];
        }
        $this->query('INSERT INTO conversations (task_id,client_id,worker_id,created_at,updated_at) VALUES (?,?,?,?,?)', [$taskId, $clientId, $workerId, date('Y-m-d H:i:s'), date('Y-m-d H:i:s')]);
        return (int)$this->db->lastInsertId();
    }
}
