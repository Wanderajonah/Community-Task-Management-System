<?php
declare(strict_types=1);

final class AdminController extends Controller
{
    public function index(): void
    {
        $platform = new Platform();
        $this->view('admin/index', [
            'title' => 'Dashboard',
            'stats' => $platform->stats(),
            'series' => $platform->dashboardSeries(),
            'recentTasks' => $platform->recentTasks(),
            'pendingTasks' => $platform->pendingApprovals(),
            'communities' => $platform->topCommunities(),
            'monthly' => $platform->thisMonth(),
            'payouts' => (new Payment())->payoutQueue(),
        ], 'admin');
    }

    public function users(): void
    {
        $filters = Request::all();
        $role = ($filters['role'] ?? '') === 'worker' ? 'worker' : 'client';
        $filters['role'] = $role;
        $this->view('admin/users', ['title' => $role === 'worker' ? 'Workers' : 'Clients', 'users' => (new User())->listing($filters)], 'admin');
    }

    public function verifyWorker(): void
    {
        (new User())->verify((int)Request::input('user_id'), (string)Request::input('status'));
        Session::flash('success', 'Worker verification updated.');
        redirect('admin/users?role=worker');
    }

    public function tasks(): void
    {
        $filters = Request::all();
        $filters['include_pending'] = 1;
        $this->view('admin/tasks', ['title' => 'Tasks', 'tasks' => (new Task())->listing($filters), 'categories' => (new Platform())->categories()], 'admin');
    }

    public function taskApproval(): void
    {
        $taskId = (int)Request::input('task_id');
        $action = (string)Request::input('action');
        if (!in_array($action, ['approve', 'reject'], true)) {
            Session::flash('error', 'Invalid approval action.');
            redirect('admin/tasks');
        }
        $task = (new Task())->find($taskId);
        if (!$task) {
            Session::flash('error', 'Task not found.');
            redirect('admin/tasks');
        }
        (new Task())->approve($taskId, $action);
        (new Platform())->audit(auth()['id'], $action, 'tasks', $taskId);
        (new Notification())->create((int)$task['client_id'], $action === 'approve' ? 'Your job is live' : 'Your job was not approved', $action === 'approve'
            ? 'Your job "' . $task['title'] . '" has been approved and is now visible to job seekers.'
            : 'Your job "' . $task['title'] . '" was reviewed and not approved. Contact the community admins for details.', url('tasks/show?id=' . $taskId));
        Session::flash('success', 'Task ' . $action . 'd and the client has been notified.');
        redirect('admin/tasks');
    }

    public function userStatus(): void
    {
        $target = (new User())->find((int)Request::input('user_id'));
        if (!$target || in_array($target['role'], ['admin'], true)) {
            Session::flash('error', 'That account cannot be modified.');
            redirect('admin/users?role=' . urlencode((string)Request::input('role')));
        }
        $status = (string)Request::input('status');
        if (!in_array($status, ['active', 'suspended'], true)) {
            Session::flash('error', 'Invalid account status.');
            redirect('admin/users?role=' . urlencode((string)Request::input('role')));
        }
        (new User())->setStatus((int)$target['id'], $status);
        (new Platform())->audit(auth()['id'], $status, 'users', (int)$target['id']);
        Session::flash('success', ($target['role'] === 'worker' ? 'Worker' : 'Account') . ' ' . $status . '.');
        redirect('admin/users?role=' . urlencode((string)Request::input('role')));
    }

    public function createUserForm(): void
    {
        $this->view('admin/user_form', ['title' => 'Add User', 'communities' => (new Platform())->communities()], 'admin');
    }

    public function storeUser(): void
    {
        $data = Request::all();
        $errors = Validator::require($data, ['name' => 'Name', 'email' => 'Email', 'phone' => 'Phone', 'password' => 'Password', 'role' => 'Role']);
        if ($errors || !Validator::email((string)$data['email']) || !in_array($data['role'], ['client', 'worker'], true)) {
            Session::flash('error', 'Please complete the form correctly with a valid email.');
            redirect('admin/users/create');
        }
        if ((new User())->findByEmail((string)$data['email'])) {
            Session::flash('error', 'An account already exists for that email.');
            redirect('admin/users/create');
        }
        $data['email_verified_at'] = date('Y-m-d H:i:s');
        $data['status'] = 'active';
        $id = (new User())->create($data);
        (new Platform())->audit(auth()['id'], 'create', 'users', $id);
        Session::flash('success', ($data['role'] === 'worker' ? 'Worker' : 'Client') . ' account created.');
        redirect($data['role'] === 'worker' ? 'admin/users?role=worker' : 'admin/users?role=client');
    }

    public function manage(): void
    {
        $table = (string)Request::input('table', 'categories');
        $this->view('admin/manage', ['title' => ucfirst(str_replace('_', ' ', $table)), 'table' => $table, 'rows' => (new AdminRepository())->rows($table)], 'admin');
    }

    public function save(): void
    {
        $repo = new AdminRepository();
        $id = $repo->save((string)Request::input('table'), Request::all());
        (new Platform())->audit(auth()['id'], 'save', (string)Request::input('table'), $id);
        Session::flash('success', 'Record saved.');
        redirect('admin/manage?table=' . urlencode((string)Request::input('table')));
    }

    public function delete(): void
    {
        (new AdminRepository())->delete((string)Request::input('table'), (int)Request::input('id'));
        Session::flash('success', 'Record deleted.');
        redirect('admin/manage?table=' . urlencode((string)Request::input('table')));
    }

    public function reports(): void
    {
        $rows = (new Task())->listing(Request::all());
        $format = Request::input('export');
        if ($format === 'csv') {
            Exporter::csv('ctms-tasks.csv', $rows);
        }
        if ($format === 'excel') {
            Exporter::excel('ctms-tasks.xlsx', $rows);
        }
        if ($format === 'pdf') {
            ob_start();
            require APP_PATH . '/views/admin/report_pdf.php';
            Exporter::pdf('ctms-report.pdf', ob_get_clean());
        }
        $this->view('admin/reports', ['title' => 'Reports', 'rows' => $rows], 'admin');
    }

    public function payouts(): void
    {
        $payment = new Payment();
        $this->view('admin/payouts', [
            'title' => 'Payouts',
            'queue' => $payment->payoutQueue(),
            'paid' => $payment->recentPayouts(),
            'stats' => (new Platform())->stats(),
        ], 'admin');
    }

    public function payout(): void
    {
        $paymentId = (int)Request::input('payment_id');
        $payment = (new Payment())->payoutRow($paymentId);
        if (!$payment || $payment['status'] !== 'completed' || $payment['paid_out_at'] !== null) {
            Session::flash('error', 'That payout is not waiting to be paid.');
            redirect('admin/payouts');
        }
        (new Payment())->payout($paymentId);
        (new Platform())->audit(auth()['id'], 'payout', 'payments', $paymentId);
        (new Notification())->create((int)$payment['payee_id'], 'Payout received', 'Your payout of ' . money($payment['amount']) . ' for "' . $payment['task_title'] . '" has been paid out. Thank you for working with the community.', url('wallet'));
        Session::flash('success', 'Payout of ' . money($payment['amount']) . ' marked as paid to ' . $payment['worker'] . '.');
        redirect('admin/payouts');
    }
}
