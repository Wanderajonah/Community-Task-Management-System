<?php
declare(strict_types=1);

final class Task extends Model
{
    public function listing(array $filters = []): array
    {
        $sql = 'SELECT t.*,c.name category,c.icon,u.name client,cm.name community,o.name organization,o.location organization_location,o.sector organization_sector,
                (SELECT COUNT(*) FROM applications a WHERE a.task_id=t.id) applications_count
                FROM tasks t JOIN categories c ON c.id=t.category_id JOIN users u ON u.id=t.client_id
                LEFT JOIN communities cm ON cm.id=t.community_id LEFT JOIN organizations o ON o.id=t.organization_id
                WHERE t.deleted_at IS NULL';
        $params = [];
        foreach (['status' => 't.status', 'category_id' => 't.category_id', 'client_id' => 't.client_id', 'assigned_worker_id' => 't.assigned_worker_id', 'job_type' => 't.job_type', 'organization_id' => 't.organization_id'] as $key => $column) {
            if (!empty($filters[$key])) {
                $sql .= " AND {$column}=?";
                $params[] = $filters[$key];
            }
        }
        if (!empty($filters['q'])) {
            $sql .= ' AND (t.title LIKE ? OR t.description LIKE ? OR t.location LIKE ? OR t.required_skills LIKE ? OR t.qualifications LIKE ?)';
            $term = '%' . $filters['q'] . '%';
            array_push($params, $term, $term, $term, $term, $term);
        }
        if (empty($filters['include_pending'])) {
            $sql .= " AND t.approval_status='approved'";
        }
        $sql .= ' ORDER BY t.created_at DESC LIMIT 200';
        return $this->all($sql, $params);
    }

    public function find(int $id): ?array
    {
        return $this->first('SELECT t.*,c.name category,u.name client,u.phone client_phone,cm.name community,o.name organization,o.location organization_location,o.sector organization_sector,o.contact_person organization_contact,o.phone organization_phone
            FROM tasks t JOIN categories c ON c.id=t.category_id JOIN users u ON u.id=t.client_id
            LEFT JOIN communities cm ON cm.id=t.community_id LEFT JOIN organizations o ON o.id=t.organization_id
            WHERE t.id=? AND t.deleted_at IS NULL', [$id]);
    }

    public function featured(): ?array
    {
        return $this->first('SELECT t.*,c.name category,cm.name community
            FROM tasks t JOIN categories c ON c.id=t.category_id
            LEFT JOIN communities cm ON cm.id=t.community_id
            WHERE t.status="open" AND t.approval_status="approved" AND t.deleted_at IS NULL
            ORDER BY t.created_at DESC LIMIT 1');
    }

    public function create(array $data): int
    {
        $this->query('INSERT INTO tasks (client_id,category_id,community_id,organization_id,title,description,budget,job_type,pay_rate,pay_period,qualifications,required_skills,min_age,max_age,currency,location,latitude,longitude,due_at,status,approval_status,created_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW())', [
            $data['client_id'], $data['category_id'], $data['community_id'] ?? null, $data['organization_id'] ?? null, $data['title'], $data['description'],
            $data['budget'], $data['job_type'] ?? 'paid', $data['pay_rate'] ?? ($data['budget'] ?? 0), $data['pay_period'] ?? 'lump_sum',
            $data['qualifications'] ?? null, $data['required_skills'] ?? null, $data['min_age'] ?? null, $data['max_age'] ?? null,
            'UGX', $data['location'], $data['latitude'] ?? null, $data['longitude'] ?? null, $data['due_at'], $data['status'] ?? 'pending_approval', $data['approval_status'] ?? 'pending',
        ]);
        return (int)$this->db->lastInsertId();
    }

    public function approve(int $id, string $action): void
    {
        if ($action === 'approve') {
            $this->query('UPDATE tasks SET status="open", approval_status="approved", updated_at=NOW() WHERE id=?', [$id]);
            return;
        }
        $this->query('UPDATE tasks SET status="cancelled", approval_status="rejected", updated_at=NOW() WHERE id=?', [$id]);
    }

    public function update(int $id, array $data): void
    {
        $this->query('UPDATE tasks SET category_id=?,community_id=?,organization_id=?,title=?,description=?,budget=?,job_type=?,pay_rate=?,pay_period=?,qualifications=?,required_skills=?,min_age=?,max_age=?,location=?,latitude=?,longitude=?,due_at=?,status=?,updated_at=NOW() WHERE id=?', [
            $data['category_id'], $data['community_id'] ?: null, $data['organization_id'] ?: null, $data['title'], $data['description'], $data['budget'],
            $data['job_type'] ?? 'paid', $data['pay_rate'] ?? null, $data['pay_period'] ?? 'lump_sum',
            $data['qualifications'] ?? null, $data['required_skills'] ?? null, $data['min_age'] ?: null, $data['max_age'] ?: null,
            $data['location'], $data['latitude'] ?: null, $data['longitude'] ?: null, $data['due_at'], $data['status'], $id,
        ]);
    }

    public function apply(int $taskId, int $workerId, string $message, float $bid, ?string $cvPath = null, ?string $letterPath = null): void
    {
        $this->query('INSERT INTO applications (task_id,worker_id,message,cv_path,letter_path,bid_amount,status,created_at) VALUES (?,?,?,?,?,?, "pending", NOW())
            ON DUPLICATE KEY UPDATE message=VALUES(message), cv_path=COALESCE(VALUES(cv_path),cv_path), letter_path=COALESCE(VALUES(letter_path),letter_path), bid_amount=VALUES(bid_amount), status="pending", updated_at=NOW()', [$taskId, $workerId, $message, $cvPath, $letterPath, $bid]);
    }

    public function respond(int $applicationId, string $response): void
    {
        $this->query('UPDATE applications SET response=?, response_at=NOW(), updated_at=NOW() WHERE id=?', [$response, $applicationId]);
    }

    public function applications(int $taskId): array
    {
        return $this->all('SELECT a.*,u.name worker,u.phone,u.email,wp.verification_status,COALESCE(AVG(r.rating),0) rating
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
    }

    public function confirmWorker(int $taskId): void
    {
        $this->query('UPDATE tasks SET worker_completed_at=NOW(), status="in_progress", updated_at=NOW() WHERE id=? AND worker_completed_at IS NULL', [$taskId]);
    }

    public function confirmClient(int $taskId): void
    {
        $this->query('UPDATE tasks SET client_completed_at=NOW(), status="in_progress", updated_at=NOW() WHERE id=? AND client_completed_at IS NULL', [$taskId]);
    }

    public function completeTask(int $taskId): void
    {
        $this->query('UPDATE tasks SET status="completed", completed_at=NOW(), updated_at=NOW() WHERE id=?', [$taskId]);
    }

    public function organization(): array
    {
        return $this->all('SELECT * FROM organizations WHERE status="active" ORDER BY name');
    }
}
