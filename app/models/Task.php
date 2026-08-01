<?php
declare(strict_types=1);

final class Task extends Model
{
    public function listing(array $filters = []): array
    {
        $sql = 'SELECT t.*,c.name category,c.icon,u.name client,cm.name community,
                (SELECT COUNT(*) FROM applications a WHERE a.task_id=t.id) applications_count
                FROM tasks t JOIN categories c ON c.id=t.category_id JOIN users u ON u.id=t.client_id
                LEFT JOIN communities cm ON cm.id=t.community_id WHERE t.deleted_at IS NULL';
        $params = [];
        foreach (['status' => 't.status', 'category_id' => 't.category_id', 'client_id' => 't.client_id', 'assigned_worker_id' => 't.assigned_worker_id'] as $key => $column) {
            if (!empty($filters[$key])) {
                $sql .= " AND {$column}=?";
                $params[] = $filters[$key];
            }
        }
        if (!empty($filters['q'])) {
            $sql .= ' AND (t.title LIKE ? OR t.description LIKE ? OR t.location LIKE ?)';
            $term = '%' . $filters['q'] . '%';
            array_push($params, $term, $term, $term);
        }
        $sql .= ' ORDER BY t.created_at DESC LIMIT 200';
        return $this->all($sql, $params);
    }

    public function find(int $id): ?array
    {
        return $this->first('SELECT t.*,c.name category,u.name client,u.phone client_phone,cm.name community
            FROM tasks t JOIN categories c ON c.id=t.category_id JOIN users u ON u.id=t.client_id LEFT JOIN communities cm ON cm.id=t.community_id
            WHERE t.id=? AND t.deleted_at IS NULL', [$id]);
    }

    public function create(array $data): int
    {
        $this->query('INSERT INTO tasks (client_id,category_id,community_id,title,description,budget,currency,location,latitude,longitude,due_at,status,approval_status,created_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,NOW())', [
            $data['client_id'], $data['category_id'], $data['community_id'] ?? null, $data['title'], $data['description'],
            $data['budget'], 'UGX', $data['location'], $data['latitude'] ?? null, $data['longitude'] ?? null, $data['due_at'], 'open', 'approved',
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $this->query('UPDATE tasks SET category_id=?,community_id=?,title=?,description=?,budget=?,location=?,latitude=?,longitude=?,due_at=?,status=?,updated_at=NOW() WHERE id=?', [
            $data['category_id'], $data['community_id'] ?: null, $data['title'], $data['description'], $data['budget'], $data['location'], $data['latitude'] ?: null, $data['longitude'] ?: null, $data['due_at'], $data['status'], $id,
        ]);
    }

    public function apply(int $taskId, int $workerId, string $message, float $bid): void
    {
        $this->query('INSERT INTO applications (task_id,worker_id,message,bid_amount,status,created_at) VALUES (?,?,?,?, "pending", NOW())
            ON DUPLICATE KEY UPDATE message=VALUES(message), bid_amount=VALUES(bid_amount), status="pending", updated_at=NOW()', [$taskId, $workerId, $message, $bid]);
    }

    public function applications(int $taskId): array
    {
        return $this->all('SELECT a.*,u.name worker,u.phone,wp.verification_status,COALESCE(AVG(r.rating),0) rating
            FROM applications a JOIN users u ON u.id=a.worker_id LEFT JOIN worker_profiles wp ON wp.user_id=u.id LEFT JOIN ratings r ON r.reviewee_id=u.id
            WHERE a.task_id=? GROUP BY a.id ORDER BY a.created_at DESC', [$taskId]);
    }

    public function applicationAction(int $applicationId, string $status): void
    {
        $app = $this->first('SELECT * FROM applications WHERE id=?', [$applicationId]);
        if (!$app) {
            return;
        }
        $this->query('UPDATE applications SET status=?, updated_at=NOW() WHERE id=?', [$status, $applicationId]);
        if ($status === 'accepted') {
            $this->query('UPDATE tasks SET assigned_worker_id=?, status="assigned", updated_at=NOW() WHERE id=?', [$app['worker_id'], $app['task_id']]);
            $this->query('UPDATE applications SET status="rejected", updated_at=NOW() WHERE task_id=? AND id<>?', [$app['task_id'], $applicationId]);
        }
    }

    public function rate(array $data): void
    {
        $this->query('INSERT INTO ratings (task_id,reviewer_id,reviewee_id,rating,review,status,created_at) VALUES (?,?,?,?,?,"published",NOW())', [
            $data['task_id'], $data['reviewer_id'], $data['reviewee_id'], $data['rating'], $data['review'],
        ]);
        $this->query('UPDATE tasks SET status="completed", completed_at=NOW() WHERE id=?', [$data['task_id']]);
    }

    public function recordPayment(array $data): void
    {
        $fee = round(((float)$data['amount']) * 0.02, 2);
        $this->query('INSERT INTO payments (task_id,payer_id,payee_id,amount,platform_fee,method,provider_reference,status,paid_at,created_at) VALUES (?,?,?,?,?,?,?,"completed",NOW(),NOW())', [
            $data['task_id'], $data['payer_id'], $data['payee_id'], $data['amount'], $fee, $data['method'], $data['provider_reference'],
        ]);
    }
}
