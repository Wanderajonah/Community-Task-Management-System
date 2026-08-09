<?php
declare(strict_types=1);

final class DashboardController extends Controller
{
    public function index(): void
    {
        $user = auth();
        if ($user['role'] === 'admin') {
            redirect('admin');
        }

        $db = Database::connection();
        $userId = (int)$user['id'];

        if ($user['role'] === 'worker') {
            $this->workerDashboard($userId, $user);
            return;
        }

        $this->clientDashboard($userId, $user);
    }

    private function monthlyChange(float|int $cur, float|int $prev): float
    {
        if ($prev <= 0) {
            return $cur > 0 ? 100.0 : 0.0;
        }
        return round((($cur - $prev) / $prev) * 100, 1);
    }

    private function lastMonths(int $n = 6): array
    {
        $labels = [];
        $map = [];
        for ($i = $n - 1; $i >= 0; $i--) {
            $ts = strtotime("-{$i} months");
            $labels[] = date('M', $ts);
            $map[date('Y-m', $ts)] = 0;
        }
        return [$labels, $map];
    }

    private function monthSeries(string $sql, array $params, int $n = 6): array
    {
        [$labels, $map] = $this->lastMonths($n);
        $db = Database::connection();
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        foreach ($stmt->fetchAll() as $r) {
            if (isset($map[$r['ym']])) {
                $map[$r['ym']] = (int)$r['total'];
            }
        }
        return [$labels, array_values($map)];
    }

    private function momChange(PDOStatement $stmt): float
    {
        $r = $stmt->fetch() ?: ['c' => 0, 'p' => 0];
        return $this->monthlyChange((int)$r['c'], (int)$r['p']);
    }

    private function clientDashboard(int $userId, array $user): void
    {
        $db = Database::connection();
        $db->prepare('UPDATE notifications SET read_at=NOW() WHERE user_id=? AND read_at IS NULL')->execute([$userId]);

        $posted = $db->prepare('SELECT COUNT(*) total FROM tasks WHERE client_id=? AND deleted_at IS NULL');
        $posted->execute([$userId]);
        $postedCount = (int)$posted->fetch()['total'];

        $open = $db->prepare('SELECT COUNT(*) total FROM tasks WHERE client_id=? AND status="open" AND deleted_at IS NULL');
        $open->execute([$userId]);
        $openCount = (int)$open->fetch()['total'];

        $inProgress = $db->prepare('SELECT COUNT(*) total FROM tasks WHERE client_id=? AND status IN ("assigned","in_progress") AND deleted_at IS NULL');
        $inProgress->execute([$userId]);
        $inProgressCount = (int)$inProgress->fetch()['total'];

        $completed = $db->prepare('SELECT COUNT(*) total FROM tasks WHERE client_id=? AND status="completed" AND deleted_at IS NULL');
        $completed->execute([$userId]);
        $completedCount = (int)$completed->fetch()['total'];

        $budget = $db->prepare('SELECT COALESCE(SUM(budget),0) total FROM tasks WHERE client_id=? AND deleted_at IS NULL');
        $budget->execute([$userId]);
        $budgetTotal = (float)$budget->fetch()['total'];

        $appsTotalStmt = $db->prepare('SELECT COUNT(*) total FROM applications a JOIN tasks t ON t.id=a.task_id WHERE t.client_id=?');
        $appsTotalStmt->execute([$userId]);
        $appsTotal = (int)$appsTotalStmt->fetch()['total'];

        $recentTasks = (new Task())->listing(['client_id' => $userId, 'include_pending' => 1]);

        $applicationsStmt = $db->prepare('SELECT a.id,a.bid_amount,a.status,a.created_at,a.worker_id,a.message,t.title task_title,w.name worker_name
            FROM applications a JOIN tasks t ON t.id=a.task_id JOIN users w ON w.id=a.worker_id
            WHERE t.client_id=? ORDER BY a.created_at DESC LIMIT 8');
        $applicationsStmt->execute([$userId]);
        $applications = $applicationsStmt->fetchAll();

        // month-over-month changes
        $stmt = $db->prepare("SELECT SUM(created_at >= DATE_FORMAT(NOW(),'%Y-%m-01')) c,
                SUM(created_at >= DATE_FORMAT(DATE_SUB(NOW(), INTERVAL 1 MONTH),'%Y-%m-01') AND created_at < DATE_FORMAT(NOW(),'%Y-%m-01')) p
            FROM tasks WHERE client_id=? AND deleted_at IS NULL");
        $stmt->execute([$userId]);
        $postedChange = $this->momChange($stmt);

        $stmt = $db->prepare("SELECT SUM(a.created_at >= DATE_FORMAT(NOW(),'%Y-%m-01')) c,
                SUM(a.created_at >= DATE_FORMAT(DATE_SUB(NOW(), INTERVAL 1 MONTH),'%Y-%m-01') AND a.created_at < DATE_FORMAT(NOW(),'%Y-%m-01')) p
            FROM applications a JOIN tasks t ON t.id=a.task_id WHERE t.client_id=?");
        $stmt->execute([$userId]);
        $appsChange = $this->momChange($stmt);

        $stmt = $db->prepare("SELECT SUM(status='completed' AND updated_at >= DATE_FORMAT(NOW(),'%Y-%m-01')) c,
                SUM(status='completed' AND updated_at >= DATE_FORMAT(DATE_SUB(NOW(), INTERVAL 1 MONTH),'%Y-%m-01') AND updated_at < DATE_FORMAT(NOW(),'%Y-%m-01')) p
            FROM tasks WHERE client_id=? AND deleted_at IS NULL");
        $stmt->execute([$userId]);
        $completedChange = $this->momChange($stmt);

        $stmt = $db->prepare("SELECT COALESCE(SUM(CASE WHEN created_at >= DATE_FORMAT(NOW(),'%Y-%m-01') THEN budget END),0) c,
                COALESCE(SUM(CASE WHEN created_at >= DATE_FORMAT(DATE_SUB(NOW(), INTERVAL 1 MONTH),'%Y-%m-01') AND created_at < DATE_FORMAT(NOW(),'%Y-%m-01') THEN budget END),0) p
            FROM tasks WHERE client_id=? AND deleted_at IS NULL");
        $stmt->execute([$userId]);
        $budgetChange = $this->momChange($stmt);

        // chart series
        [$labels, $tasksSeries] = $this->monthSeries(
            "SELECT DATE_FORMAT(created_at,'%Y-%m') ym, COUNT(*) total FROM tasks WHERE client_id=? AND deleted_at IS NULL AND created_at >= ? GROUP BY ym",
            [$userId, date('Y-m-01', strtotime('-5 months'))]
        );
        [$l2, $appsSeries] = $this->monthSeries(
            "SELECT DATE_FORMAT(a.created_at,'%Y-%m') ym, COUNT(*) total FROM applications a JOIN tasks t ON t.id=a.task_id WHERE t.client_id=? AND a.created_at >= ? GROUP BY ym",
            [$userId, date('Y-m-01', strtotime('-5 months'))]
        );

        $cats = $db->prepare('SELECT c.name label, COUNT(*) value FROM tasks t JOIN categories c ON c.id=t.category_id
            WHERE t.client_id=? AND t.deleted_at IS NULL GROUP BY c.name ORDER BY value DESC LIMIT 5');
        $cats->execute([$userId]);
        $topCategories = $cats->fetchAll();

        $notifications = (new Notification())->forUser($userId);
        $unread = (new Notification())->unreadCount($userId);

        $this->view('dashboard/client', [
            'title' => 'Client Dashboard',
            'metrics' => [
                ['label' => 'Total posted', 'value' => number_format($postedCount), 'change' => $postedChange, 'icon' => 'bi-file-earmark-text', 'tone' => 'ds-blue'],
                ['label' => 'Applications', 'value' => number_format($appsTotal), 'change' => $appsChange, 'icon' => 'bi-people', 'tone' => 'ds-amber'],
                ['label' => 'Completed', 'value' => number_format($completedCount), 'change' => $completedChange, 'icon' => 'bi-check2-circle', 'tone' => 'ds-green'],
                ['label' => 'Total budget', 'value' => money($budgetTotal), 'change' => $budgetChange, 'icon' => 'bi-cash-stack', 'tone' => 'ds-rose'],
            ],
            'chart' => [
                'title' => 'Tasks & Applications',
                'subtitle' => 'Activity over the last 6 months',
                'totalLabel' => 'Total tasks',
                'totalValue' => number_format($postedCount),
                'totalChange' => $postedChange,
                'total2Label' => 'Applications',
                'total2Value' => number_format($appsTotal),
                'total2Change' => $appsChange,
            ],
            'series' => [
                'labels' => $labels,
                'primary' => ['name' => 'Tasks', 'data' => $tasksSeries],
                'secondary' => ['name' => 'Applications', 'data' => $appsSeries],
                'categories' => $topCategories,
            ],
            'open' => $openCount,
            'in_progress' => $inProgressCount,
            'tasks' => $recentTasks,
            'applications' => $applications,
            'notifications' => $notifications,
            'unread' => $unread,
        ], 'dashboard');
    }

    private function workerDashboard(int $userId, array $user): void
    {
        $db = Database::connection();
        $db->prepare('UPDATE notifications SET read_at=NOW() WHERE user_id=? AND read_at IS NULL')->execute([$userId]);

        $availableStmt = $db->prepare('SELECT COUNT(*) total FROM tasks WHERE status="open" AND deleted_at IS NULL');
        $availableStmt->execute();
        $available = (int)$availableStmt->fetch()['total'];

        $appliedStmt = $db->prepare('SELECT COUNT(*) total FROM applications WHERE worker_id=?');
        $appliedStmt->execute([$userId]);
        $applied = (int)$appliedStmt->fetch()['total'];

        $hiredStmt = $db->prepare('SELECT COUNT(*) total FROM tasks WHERE assigned_worker_id=? AND status IN ("assigned","in_progress")');
        $hiredStmt->execute([$userId]);
        $hired = (int)$hiredStmt->fetch()['total'];

        $doneStmt = $db->prepare('SELECT COUNT(*) total FROM tasks WHERE assigned_worker_id=? AND status="completed"');
        $doneStmt->execute([$userId]);
        $done = (int)$doneStmt->fetch()['total'];

        $earningsStmt = $db->prepare('SELECT COALESCE(SUM(p.amount),0) total FROM payments p WHERE p.payee_id=? AND p.status="completed"');
        $earningsStmt->execute([$userId]);
        $earnings = (float)$earningsStmt->fetch()['total'];

        $profileStmt = $db->prepare('SELECT availability_status,experience_years,hourly_rate,verification_status,portfolio_url FROM worker_profiles WHERE user_id=?');
        $profileStmt->execute([$userId]);
        $profile = $profileStmt->fetch() ?: ['availability_status' => 'available', 'experience_years' => 0, 'hourly_rate' => null, 'verification_status' => 'pending', 'portfolio_url' => null];

        $availableJobs = (new Task())->listing(['status' => 'open']);

        $myApplicationsStmt = $db->prepare('SELECT a.id,a.bid_amount,a.status,a.created_at,a.task_id,t.title task_title,t.budget task_budget,t.location,t.category_id,c.name category,t.status task_status
            FROM applications a JOIN tasks t ON t.id=a.task_id LEFT JOIN categories c ON c.id=t.category_id
            WHERE a.worker_id=? ORDER BY a.created_at DESC LIMIT 8');
        $myApplicationsStmt->execute([$userId]);
        $myApplications = $myApplicationsStmt->fetchAll();

        // month-over-month changes
        $stmt = $db->prepare("SELECT SUM(status='open' AND created_at >= DATE_FORMAT(NOW(),'%Y-%m-01')) c,
                SUM(status='open' AND created_at >= DATE_FORMAT(DATE_SUB(NOW(), INTERVAL 1 MONTH),'%Y-%m-01') AND created_at < DATE_FORMAT(NOW(),'%Y-%m-01')) p
            FROM tasks WHERE deleted_at IS NULL");
        $stmt->execute();
        $availableChange = $this->momChange($stmt);

        $stmt = $db->prepare("SELECT SUM(created_at >= DATE_FORMAT(NOW(),'%Y-%m-01')) c,
                SUM(created_at >= DATE_FORMAT(DATE_SUB(NOW(), INTERVAL 1 MONTH),'%Y-%m-01') AND created_at < DATE_FORMAT(NOW(),'%Y-%m-01')) p
            FROM applications WHERE worker_id=?");
        $stmt->execute([$userId]);
        $appliedChange = $this->momChange($stmt);

        $stmt = $db->prepare("SELECT SUM(status='completed' AND updated_at >= DATE_FORMAT(NOW(),'%Y-%m-01')) c,
                SUM(status='completed' AND updated_at >= DATE_FORMAT(DATE_SUB(NOW(), INTERVAL 1 MONTH),'%Y-%m-01') AND updated_at < DATE_FORMAT(NOW(),'%Y-%m-01')) p
            FROM tasks WHERE assigned_worker_id=?");
        $stmt->execute([$userId]);
        $completedChange = $this->momChange($stmt);

        $stmt = $db->prepare("SELECT COALESCE(SUM(CASE WHEN created_at >= DATE_FORMAT(NOW(),'%Y-%m-01') THEN amount END),0) c,
                COALESCE(SUM(CASE WHEN created_at >= DATE_FORMAT(DATE_SUB(NOW(), INTERVAL 1 MONTH),'%Y-%m-01') AND created_at < DATE_FORMAT(NOW(),'%Y-%m-01') THEN amount END),0) p
            FROM payments WHERE payee_id=? AND status='completed'");
        $stmt->execute([$userId]);
        $earningsChange = $this->momChange($stmt);

        // chart series
        [$labels, $earningsSeries] = $this->monthSeries(
            "SELECT DATE_FORMAT(created_at,'%Y-%m') ym, COALESCE(SUM(amount),0) total FROM payments WHERE payee_id=? AND status='completed' AND created_at >= ? GROUP BY ym",
            [$userId, date('Y-m-01', strtotime('-5 months'))]
        );
        [$l2, $jobsSeries] = $this->monthSeries(
            "SELECT DATE_FORMAT(updated_at,'%Y-%m') ym, COUNT(*) total FROM tasks WHERE assigned_worker_id=? AND status='completed' AND updated_at >= ? GROUP BY ym",
            [$userId, date('Y-m-01', strtotime('-5 months'))]
        );

        $cats = $db->prepare('SELECT c.name label, COUNT(*) value FROM tasks t JOIN categories c ON c.id=t.category_id
            WHERE t.status="open" AND t.deleted_at IS NULL GROUP BY c.name ORDER BY value DESC LIMIT 5');
        $cats->execute();
        $topCategories = $cats->fetchAll();

        $notifications = (new Notification())->forUser($userId);
        $unread = (new Notification())->unreadCount($userId);

        $this->view('dashboard/worker', [
            'title' => 'Worker Dashboard',
            'metrics' => [
                ['label' => 'Jobs available', 'value' => number_format($available), 'change' => $availableChange, 'icon' => 'bi-briefcase', 'tone' => 'ds-blue'],
                ['label' => 'Applications sent', 'value' => number_format($applied), 'change' => $appliedChange, 'icon' => 'bi-send-check', 'tone' => 'ds-amber'],
                ['label' => 'Jobs completed', 'value' => number_format($done), 'change' => $completedChange, 'icon' => 'bi-patch-check', 'tone' => 'ds-green'],
                ['label' => 'Total earnings', 'value' => money($earnings), 'change' => $earningsChange, 'icon' => 'bi-wallet2', 'tone' => 'ds-rose'],
            ],
            'chart' => [
                'title' => 'Earnings & Jobs',
                'subtitle' => 'Income and completed jobs over the last 6 months',
                'totalLabel' => 'Total earnings',
                'totalValue' => money($earnings),
                'totalChange' => $earningsChange,
                'total2Label' => 'Jobs completed',
                'total2Value' => number_format($done),
                'total2Change' => $completedChange,
            ],
            'series' => [
                'labels' => $labels,
                'primary' => ['name' => 'Earnings', 'data' => $earningsSeries],
                'secondary' => ['name' => 'Jobs', 'data' => $jobsSeries],
                'categories' => $topCategories,
            ],
            'hired' => $hired,
            'done' => $done,
            'wallet' => (new Payment())->summary($userId),
            'profile' => $profile,
            'tasks' => $availableJobs,
            'applications' => $myApplications,
            'notifications' => $notifications,
            'unread' => $unread,
        ], 'dashboard');
    }
}
