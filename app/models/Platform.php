<?php
declare(strict_types=1);

final class Platform extends Model
{
    public function stats(): array
    {
        return [
            'users' => (int)$this->first('SELECT COUNT(*) total FROM users WHERE deleted_at IS NULL')['total'],
            'workers' => (int)$this->first('SELECT COUNT(*) total FROM users WHERE role="worker" AND deleted_at IS NULL')['total'],
            'clients' => (int)$this->first('SELECT COUNT(*) total FROM users WHERE role IN ("client","organization") AND deleted_at IS NULL')['total'],
            'organizations' => (int)$this->first('SELECT COUNT(*) total FROM organizations WHERE status="active"')['total'],
            'announcements' => (int)$this->first('SELECT COUNT(*) total FROM announcements WHERE status="published"')['total'],
            'tasks' => (int)$this->first('SELECT COUNT(*) total FROM tasks WHERE deleted_at IS NULL')['total'],
            'completed' => (int)$this->first('SELECT COUNT(*) total FROM tasks WHERE status="completed"')['total'],
            'in_progress' => (int)$this->first('SELECT COUNT(*) total FROM tasks WHERE status="in_progress"')['total'],
            'assigned' => (int)$this->first('SELECT COUNT(*) total FROM tasks WHERE status="assigned"')['total'],
            'pending' => (int)$this->first('SELECT COUNT(*) total FROM tasks WHERE status IN ("open","pending_approval")')['total'],
            'approvals' => (int)$this->first('SELECT COUNT(*) total FROM tasks WHERE status="pending_approval" AND deleted_at IS NULL')['total'],
            'revenue' => (float)$this->first('SELECT COALESCE(SUM(platform_fee),0) total FROM payments WHERE status="completed"')['total'],
            'escrow' => (float)$this->first('SELECT COALESCE(SUM(amount),0) total FROM payments WHERE status="pending"')['total'],
            'payouts_pending' => (int)$this->first('SELECT COUNT(*) total FROM payments WHERE status="completed" AND paid_out_at IS NULL')['total'],
            'payouts_paid' => (int)$this->first('SELECT COUNT(*) total FROM payments WHERE paid_out_at IS NOT NULL')['total'],
            'communities' => (int)$this->first('SELECT COUNT(*) total FROM communities WHERE status="active"')['total'],
        ];
    }

    public function dashboardSeries(): array
    {
        return [
            'monthly_jobs' => $this->backfillMonthly('SELECT DATE_FORMAT(created_at,"%Y-%m") label, COUNT(*) total FROM tasks WHERE deleted_at IS NULL GROUP BY label'),
            'monthly_jobs_completed' => $this->backfillMonthly('SELECT DATE_FORMAT(completed_at,"%Y-%m") label, COUNT(*) total FROM tasks WHERE status="completed" AND deleted_at IS NULL AND completed_at IS NOT NULL GROUP BY label'),
            'monthly_users' => $this->backfillMonthly('SELECT DATE_FORMAT(created_at,"%Y-%m") label, COUNT(*) total FROM users WHERE deleted_at IS NULL GROUP BY label'),
            'monthly_revenue' => $this->backfillMonthly('SELECT DATE_FORMAT(created_at,"%Y-%m") label, COALESCE(SUM(platform_fee),0) total FROM payments WHERE status="completed" GROUP BY label'),
            'top_categories' => $this->all('SELECT c.name label, COUNT(t.id) total FROM categories c LEFT JOIN tasks t ON t.category_id=c.id GROUP BY c.id HAVING COUNT(t.id) > 0 ORDER BY total DESC LIMIT 8'),
            'success_rate' => $this->all('SELECT status label, COUNT(*) total FROM tasks GROUP BY status ORDER BY FIELD(status,"completed","in_progress","assigned","open","pending_approval","cancelled","rejected","archived")'),
        ];
    }

    private function backfillMonthly(string $sql, int $months = 12): array
    {
        $map = [];
        foreach ($this->all($sql) as $row) {
            $map[$row['label']] = $row['total'];
        }
        $out = [];
        $anchor = strtotime('today');
        for ($i = $months - 1; $i >= 0; $i--) {
            $ym = date('Y-m', strtotime("first day of -{$i} months", $anchor));
            $out[] = ['label' => date('M', strtotime($ym . '-01')), 'total' => $map[$ym] ?? 0];
        }
        return $out;
    }

    public function landing(): array
    {
        return [
            'stats' => $this->stats(),
            'categories' => $this->all('SELECT * FROM categories WHERE status="active" ORDER BY name LIMIT 16'),
            'workers' => $this->all('SELECT u.id,u.name,u.phone,c.name community,wp.experience_years,wp.availability_status,COALESCE(AVG(r.rating),0) rating
                FROM users u JOIN worker_profiles wp ON wp.user_id=u.id LEFT JOIN communities c ON c.id=u.community_id LEFT JOIN ratings r ON r.reviewee_id=u.id
                WHERE u.role="worker" AND u.status="active" GROUP BY u.id ORDER BY rating DESC,u.created_at DESC LIMIT 4'),
            'jobs' => $this->all('SELECT t.*,c.name category,c.icon category_icon,u.name client,cm.name community,(SELECT COUNT(*) FROM applications a WHERE a.task_id=t.id) applications FROM tasks t JOIN categories c ON c.id=t.category_id JOIN users u ON u.id=t.client_id LEFT JOIN communities cm ON cm.id=t.community_id WHERE t.status="open" ORDER BY t.created_at DESC LIMIT 4'),
            'organizations' => $this->all('SELECT o.*,(SELECT COUNT(*) FROM tasks t WHERE t.organization_id=o.id) jobs_count FROM organizations o WHERE o.status="active" ORDER BY o.name LIMIT 4'),
            'announcements' => $this->all('SELECT * FROM announcements WHERE status="published" ORDER BY published_at DESC LIMIT 3'),
            'reviews' => $this->all('SELECT r.*,u.name reviewer,rv.name reviewee FROM ratings r JOIN users u ON u.id=r.reviewer_id JOIN users rv ON rv.id=r.reviewee_id WHERE r.status="published" ORDER BY r.created_at DESC LIMIT 6'),
            'faqs' => $this->all('SELECT * FROM cms_pages WHERE type="faq" AND status="published" ORDER BY sort_order'),
            'testimonials' => $this->all('SELECT * FROM testimonials WHERE status="published" ORDER BY created_at DESC LIMIT 4'),
            'cms' => $this->all('SELECT slug,title,body FROM cms_pages WHERE status="published"'),
        ];
    }

    public function communities(): array
    {
        return $this->all('SELECT * FROM communities WHERE status="active" ORDER BY name');
    }

    public function categories(): array
    {
        return $this->all('SELECT * FROM categories ORDER BY name');
    }

    public function recentTasks(): array
    {
        return $this->all('SELECT t.id,t.title,t.budget,t.status,t.due_at,t.created_at,c.name category,c.icon,u.name client,w.name worker
            FROM tasks t JOIN categories c ON c.id=t.category_id JOIN users u ON u.id=t.client_id
            LEFT JOIN users w ON w.id=t.assigned_worker_id
            WHERE t.deleted_at IS NULL ORDER BY t.created_at DESC LIMIT 5');
    }

    public function pendingApprovals(): array
    {
        return $this->all('SELECT t.id,t.title,t.budget,t.status,t.due_at,t.created_at,c.name category,c.icon,u.name client
            FROM tasks t JOIN categories c ON c.id=t.category_id JOIN users u ON u.id=t.client_id
            WHERE t.status="pending_approval" AND t.deleted_at IS NULL ORDER BY t.created_at DESC LIMIT 5');
    }

    public function thisMonth(): array
    {
        return [
            'tasks' => (int)$this->first("SELECT COUNT(*) total FROM tasks WHERE deleted_at IS NULL AND created_at >= DATE_FORMAT(NOW(),'%Y-%m-01')")['total'],
            'users' => (int)$this->first("SELECT COUNT(*) total FROM users WHERE deleted_at IS NULL AND created_at >= DATE_FORMAT(NOW(),'%Y-%m-01')")['total'],
            'workers' => (int)$this->first("SELECT COUNT(*) total FROM users WHERE role='worker' AND deleted_at IS NULL AND created_at >= DATE_FORMAT(NOW(),'%Y-%m-01')")['total'],
            'revenue' => (float)$this->first("SELECT COALESCE(SUM(platform_fee),0) total FROM payments WHERE status='completed' AND created_at >= DATE_FORMAT(NOW(),'%Y-%m-01')")['total'],
        ];
    }

    public function topCommunities(): array
    {
        return $this->all('SELECT c.name, COUNT(t.id) total FROM communities c
            LEFT JOIN tasks t ON t.community_id=c.id
            WHERE c.status="active" GROUP BY c.id ORDER BY total DESC LIMIT 6');
    }

    public function audit(?int $userId, string $action, string $entity, ?int $entityId = null): void
    {
        $this->query('INSERT INTO audit_logs (user_id,action,entity,entity_id,ip_address,user_agent,created_at) VALUES (?,?,?,?,?,?,NOW())', [
            $userId, $action, $entity, $entityId, $_SERVER['REMOTE_ADDR'] ?? null, substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 250),
        ]);
    }
}
