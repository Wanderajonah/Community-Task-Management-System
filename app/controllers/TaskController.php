<?php
declare(strict_types=1);

final class TaskController extends Controller
{
    public function index(): void
    {
        $this->view('tasks/index', [
            'title' => 'Community Jobs',
            'tasks' => (new Task())->listing(Request::all()),
            'categories' => (new Platform())->categories(),
        ], 'dashboard');
    }

    public function createDialog(): void
    {
        $categories = (new Platform())->categories();
        $communities = (new Platform())->communities();
        require APP_PATH . '/views/tasks/_post_dialog.php';
    }

    public function store(): void
    {
        $data = Request::all();
        $errors = Validator::require($data, ['title' => 'Title', 'category_id' => 'Category', 'description' => 'Description', 'budget' => 'Budget', 'location' => 'Location', 'due_at' => 'Due date']);

        $newCategory = trim((string)($data['new_category'] ?? ''));
        if (($data['category_id'] ?? '') === '__other' && $newCategory === '') {
            $errors[] = 'Please enter the new category name.';
        }
        $newCommunity = trim((string)($data['new_community'] ?? ''));
        if (($data['community_id'] ?? '') === '__other' && $newCommunity === '') {
            $errors[] = 'Please enter the new community name.';
        }

        if ($errors) {
            if (Request::wantsJson()) {
                $this->json(['error' => implode(' ', $errors)], 422);
                return;
            }
            Session::flash('error', implode(' ', $errors));
            $back = $_SERVER['HTTP_REFERER'] ?? '';
            $backPath = (string)parse_url($back, PHP_URL_PATH);
            if ($backPath !== '') {
                $q = parse_url($back, PHP_URL_QUERY);
                redirect($q ? $backPath . '?' . $q : $backPath);
            }
            redirect('tasks');
        }

        if (($data['category_id'] ?? '') === '__other') {
            $data['category_id'] = $this->resolveCategoryId($newCategory);
        }
        unset($data['new_category']);

        if (($data['community_id'] ?? '') === '__other') {
            $data['community_id'] = $this->resolveCommunityId($newCommunity);
        } elseif (($data['community_id'] ?? '') === '') {
            $data['community_id'] = null;
        }
        unset($data['new_community']);

        $data['client_id'] = auth()['id'];
        $id = (new Task())->create($data);
        (new Platform())->audit(auth()['id'], 'create', 'tasks', $id);
        Session::flash('success', 'Task posted and visible to available workers.');
        if (Request::wantsJson()) {
            $this->json(['ok' => true]);
            return;
        }
        redirect('tasks');
    }

    private function resolveCategoryId(string $name): int
    {
        $db = Database::connection();
        $stmt = $db->prepare('SELECT id FROM categories WHERE name=?');
        $stmt->execute([$name]);
        $row = $stmt->fetch();
        if ($row) {
            return (int)$row['id'];
        }
        $db->prepare('INSERT INTO categories (name,icon,status,created_at) VALUES (?,"bi-briefcase","active",NOW())')->execute([$name]);
        return (int)$db->lastInsertId();
    }

    private function resolveCommunityId(string $name): int
    {
        $db = Database::connection();
        $stmt = $db->prepare('SELECT id FROM communities WHERE name=?');
        $stmt->execute([$name]);
        $row = $stmt->fetch();
        if ($row) {
            return (int)$row['id'];
        }
        $db->prepare('INSERT INTO communities (name,division,status,created_at) VALUES (?,"Nakawa Division","active",NOW())')->execute([$name]);
        return (int)$db->lastInsertId();
    }

    public function show(): void
    {
        $task = (new Task())->find((int)Request::input('id'));
        if (!$task) {
            http_response_code(404);
            $this->view('errors/404', ['title' => 'Task not found']);
            return;
        }
        $this->view('tasks/show', ['title' => $task['title'], 'task' => $task, 'applications' => (new Task())->applications((int)$task['id'])], 'dashboard');
    }

    public function edit(): void
    {
        $task = (new Task())->find((int)Request::input('id'));
        $this->view('tasks/form', ['title' => 'Edit Task', 'task' => $task, 'categories' => (new Platform())->categories(), 'communities' => (new Platform())->communities()], 'dashboard');
    }

    public function update(): void
    {
        (new Task())->update((int)Request::input('id'), Request::all());
        (new Platform())->audit(auth()['id'], 'update', 'tasks', (int)Request::input('id'));
        Session::flash('success', 'Task updated.');
        redirect('tasks/show?id=' . (int)Request::input('id'));
    }

    public function apply(): void
    {
        (new Task())->apply((int)Request::input('task_id'), auth()['id'], (string)Request::input('message'), (float)Request::input('bid_amount'));
        (new Platform())->audit(auth()['id'], 'apply', 'tasks', (int)Request::input('task_id'));
        Session::flash('success', 'Application submitted.');
        redirect('tasks/show?id=' . (int)Request::input('task_id'));
    }

    public function applicationAction(): void
    {
        (new Task())->applicationAction((int)Request::input('application_id'), (string)Request::input('status'));
        Session::flash('success', 'Application updated.');
        redirect('tasks/show?id=' . (int)Request::input('task_id'));
    }

    public function rate(): void
    {
        (new Task())->rate([
            'task_id' => (int)Request::input('task_id'),
            'reviewer_id' => auth()['id'],
            'reviewee_id' => (int)Request::input('reviewee_id'),
            'rating' => (int)Request::input('rating'),
            'review' => (string)Request::input('review'),
        ]);
        Session::flash('success', 'Review saved and task completed.');
        redirect('tasks/show?id=' . (int)Request::input('task_id'));
    }

    public function payment(): void
    {
        (new Task())->recordPayment([
            'task_id' => (int)Request::input('task_id'),
            'payer_id' => auth()['id'],
            'payee_id' => (int)Request::input('payee_id'),
            'amount' => (float)Request::input('amount'),
            'method' => (string)Request::input('method'),
            'provider_reference' => (string)Request::input('provider_reference'),
        ]);
        (new Platform())->audit(auth()['id'], 'payment', 'tasks', (int)Request::input('task_id'));
        Session::flash('success', 'Payment recorded.');
        redirect('tasks/show?id=' . (int)Request::input('task_id'));
    }
}
