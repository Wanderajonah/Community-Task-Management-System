<?php
declare(strict_types=1);

final class User extends Model
{
    public function findByEmail(string $email): ?array
    {
        return $this->first('SELECT * FROM users WHERE email = ? AND deleted_at IS NULL', [$email]);
    }

    public function findByGoogleId(string $googleId): ?array
    {
        return $this->first('SELECT * FROM users WHERE google_id = ? AND deleted_at IS NULL', [$googleId]);
    }

    public function find(int $id): ?array
    {
        return $this->first('SELECT * FROM users WHERE id = ? AND deleted_at IS NULL', [$id]);
    }

    public function create(array $data): int
    {
        $this->query('INSERT INTO users (name,email,phone,password,google_id,avatar,role,community_id,email_verified_at,status) VALUES (?,?,?,?,?,?,?,?,?,?)', [
            $data['name'], $data['email'], $data['phone'] ?? '', password_hash($data['password'], PASSWORD_DEFAULT),
            $data['google_id'] ?? null, $data['avatar'] ?? null,
            $data['role'], $data['community_id'] ?: null,
            $data['email_verified_at'] ?? date('Y-m-d H:i:s'), 'active',
        ]);
        $id = (int)$this->db->lastInsertId();
        $this->query('INSERT INTO profiles (user_id,bio,address,avatar,created_at) VALUES (?,?,?,?,NOW())', [$id, '', 'Banda, Nakawa Division', $data['avatar'] ?? null]);
        if ($data['role'] === 'worker') {
            $this->query('INSERT INTO worker_profiles (user_id,availability_status,experience_years,verification_status,created_at) VALUES (?,"available",0,"pending",NOW())', [$id]);
        }
        return $id;
    }

    public function updateProfile(int $id, array $data): void
    {
        $this->query('UPDATE users SET name=?, phone=?, community_id=?, updated_at=NOW() WHERE id=?', [$data['name'], $data['phone'], $data['community_id'] ?: null, $id]);
        $this->query('UPDATE profiles SET bio=?, address=?, national_id=?, updated_at=NOW() WHERE user_id=?', [$data['bio'], $data['address'], $data['national_id'], $id]);
        if (($data['role'] ?? '') === 'worker') {
            $exists = $this->first('SELECT id FROM worker_profiles WHERE user_id=?', [$id]);
            if ($exists) {
                $this->query('UPDATE worker_profiles SET experience_years=?, availability_status=?, hourly_rate=?, portfolio_url=?, updated_at=NOW() WHERE user_id=?', [$data['experience_years'], $data['availability_status'], $data['hourly_rate'], $data['portfolio_url'], $id]);
            } else {
                $this->query('INSERT INTO worker_profiles (user_id,experience_years,availability_status,hourly_rate,portfolio_url,verification_status,created_at) VALUES (?,?,?,?,?,"pending",NOW())', [$id, $data['experience_years'], $data['availability_status'], $data['hourly_rate'], $data['portfolio_url']]);
            }
        }
    }

    public function listing(array $filters = []): array
    {
        $sql = 'SELECT u.*, c.name community, COALESCE(AVG(r.rating),0) rating, wp.verification_status
                FROM users u
                LEFT JOIN communities c ON c.id=u.community_id
                LEFT JOIN worker_profiles wp ON wp.user_id=u.id
                LEFT JOIN ratings r ON r.reviewee_id=u.id
                WHERE u.deleted_at IS NULL';
        $params = [];
        if (!empty($filters['role'])) {
            $sql .= ' AND u.role=?';
            $params[] = $filters['role'];
        }
        if (!empty($filters['q'])) {
            $sql .= ' AND (u.name LIKE ? OR u.email LIKE ? OR u.phone LIKE ?)';
            $term = '%' . $filters['q'] . '%';
            array_push($params, $term, $term, $term);
        }
        $sql .= ' GROUP BY u.id ORDER BY u.created_at DESC LIMIT 200';
        return $this->all($sql, $params);
    }

    public function verify(int $id, string $status): void
    {
        $this->query('UPDATE worker_profiles SET verification_status=?, verified_at=IF(?="verified",NOW(),verified_at) WHERE user_id=?', [$status, $status, $id]);
    }

    public function setStatus(int $id, string $status): void
    {
        $this->query('UPDATE users SET status=?, updated_at=NOW() WHERE id=?', [$status, $id]);
    }

    public function popularWorkers(int $limit = 6): array
    {
        return $this->all('SELECT u.id,u.name,u.email,p.avatar,wp.verification_status,wp.hourly_rate,wp.availability_status,
                COALESCE(AVG(r.rating),0) rating, COUNT(r.id) rating_count,
                (SELECT COUNT(*) FROM tasks t WHERE t.assigned_worker_id=u.id AND t.status="completed") completed_jobs
            FROM users u
            LEFT JOIN worker_profiles wp ON wp.user_id=u.id
            LEFT JOIN profiles p ON p.user_id=u.id
            LEFT JOIN ratings r ON r.reviewee_id=u.id
            WHERE u.role="worker" AND u.status="active" AND u.deleted_at IS NULL AND wp.user_id IS NOT NULL
            GROUP BY u.id
            ORDER BY wp.verification_status="verified" DESC, rating DESC, completed_jobs DESC, rating_count DESC, u.id
            LIMIT ' . max(1, (int)$limit));
    }

    public function linkGoogle(int $id, string $googleId, string $avatar = ''): void
    {
        $this->query('UPDATE users SET google_id=?, avatar=IF(?<>"",?,avatar), updated_at=NOW() WHERE id=?', [$googleId, $avatar, $avatar, $id]);
    }
}
