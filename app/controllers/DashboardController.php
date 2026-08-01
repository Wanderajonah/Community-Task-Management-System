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

        $recentTasks = (new Task())->listing(['client_id' => $userId]);

        $applicationsStmt = $db->prepare('SELECT a.id,a.bid_amount,a.status,a.created_at,a.worker_id,a.message,t.title task_title,w.name worker_name
            FROM applications a JOIN tasks t ON t.id=a.task_id JOIN users w ON w.id=a.worker_id
            WHERE t.client_id=? ORDER BY a.created_at DESC LIMIT 8');
        $applicationsStmt->execute([$userId]);
        $applications = $applicationsStmt->fetchAll();

        $notifications = (new Notification())->forUser($userId);
        $unread = (new Notification())->unreadCount($userId);

        $this->view('dashboard/client', [
            'title' => 'Client Dashboard',
            'stats' => [
                'posted' => $postedCount,
                'open' => $openCount,
                'in_progress' => $inProgressCount,
                'completed' => $completedCount,
                'budget' => $budgetTotal,
            ],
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

        $notifications = (new Notification())->forUser($userId);
        $unread = (new Notification())->unreadCount($userId);

        $this->view('dashboard/worker', [
            'title' => 'Worker Dashboard',
            'stats' => [
                'available' => $available,
                'applied' => $applied,
                'hired' => $hired,
                'completed' => $done,
                'earnings' => $earnings,
            ],
            'profile' => $profile,
            'tasks' => $availableJobs,
            'applications' => $myApplications,
            'notifications' => $notifications,
            'unread' => $unread,
        ], 'dashboard');
    }
}
