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
            'communities' => $platform->topCommunities(),
            'monthly' => $platform->thisMonth(),
        ], 'admin');
    }

    public function users(): void
    {
        $this->view('admin/users', ['title' => 'Users', 'users' => (new User())->listing(Request::all())], 'admin');
    }

    public function verifyWorker(): void
    {
        (new User())->verify((int)Request::input('user_id'), (string)Request::input('status'));
        Session::flash('success', 'Worker verification updated.');
        redirect('admin/users?role=worker');
    }

    public function tasks(): void
    {
        $this->view('admin/tasks', ['title' => 'Tasks', 'tasks' => (new Task())->listing(Request::all()), 'categories' => (new Platform())->categories()], 'admin');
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
}
