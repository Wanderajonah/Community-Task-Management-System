<?php
declare(strict_types=1);

final class TaskController extends Controller
{
    public function index(): void
    {
        $layout = auth()['role'] === 'admin' ? 'admin' : 'dashboard';
        $filters = Request::all();
        if (!has_role(['worker', 'admin'])) {
            $filters['client_id'] = auth()['id'];
        }
        $this->view('tasks/index', [
            'title' => 'Community Jobs',
            'tasks' => (new Task())->listing($filters),
            'categories' => (new Platform())->categories(),
            'organizations' => (new Task())->organization(),
            'workers' => (new User())->popularWorkers(),
        ], $layout);
    }

    public function createDialog(): void
    {
        $categories = (new Platform())->categories();
        $communities = (new Platform())->communities();
        $organizations = (new Task())->organization();
        require APP_PATH . '/views/tasks/_post_dialog.php';
    }

    public function store(): void
    {
        if (has_role(['worker'])) {
            Session::flash('error', 'Only job posters can advertise tasks.');
            redirect('tasks');
        }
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
        $minAge = (int)($data['min_age'] ?? 0);
        $maxAge = (int)($data['max_age'] ?? 0);
        if ($minAge > 0 && $maxAge > 0 && $minAge > $maxAge) {
            $errors[] = 'Minimum age cannot be greater than maximum age.';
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

        if (($data['job_type'] ?? '') === 'volunteer') {
            $data['pay_rate'] = 0;
            $data['pay_period'] = 'negotiable';
        }
        $data['organization_id'] = ($data['organization_id'] ?? '') !== '' ? $data['organization_id'] : null;

        $data['client_id'] = auth()['id'];
        $isAdmin = has_role(['admin']);
        if ($isAdmin) {
            $data['status'] = 'open';
            $data['approval_status'] = 'approved';
        } else {
            $data['status'] = 'pending_approval';
            $data['approval_status'] = 'pending';
        }
        $id = (new Task())->create($data);
        (new Platform())->audit(auth()['id'], 'create', 'tasks', $id);
        if ($isAdmin) {
            (new Notification())->create((int)$data['client_id'], 'Your job is live', 'Your job has been approved and is now visible to job seekers.', url('tasks/show?id=' . $id));
        }
        Session::flash('success', $isAdmin ? 'Job advertised and now visible to job seekers.' : 'Job submitted for review. An admin will approve it before it goes live.');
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
            $this->view('errors/404', ['title' => 'Job not found']);
            return;
        }
        if (!has_role(['worker', 'admin']) && (int)$task['client_id'] !== auth()['id']) {
            Session::flash('error', 'You can only open jobs you posted.');
            redirect('tasks');
        }
        $layout = auth()['role'] === 'admin' ? 'admin' : 'dashboard';
        $payment = new Payment();
        $this->view('tasks/show', [
            'title' => $task['title'],
            'task' => $task,
            'applications' => (new Task())->applications((int)$task['id']),
            'payment' => $payment->forTask((int)$task['id']),
            'walletAvailable' => auth()['role'] === 'client' ? $payment->clientSummary((int)auth()['id'])['available'] : null,
        ], $layout);
    }

    public function edit(): void
    {
        $task = (new Task())->find((int)Request::input('id'));
        $layout = auth()['role'] === 'admin' ? 'admin' : 'dashboard';
        $this->view('tasks/form', ['title' => 'Edit Job', 'task' => $task, 'categories' => (new Platform())->categories(), 'communities' => (new Platform())->communities(), 'organizations' => (new Task())->organization()], $layout);
    }

    public function update(): void
    {
        $data = Request::all();
        if (($data['job_type'] ?? '') === 'volunteer') {
            $data['pay_rate'] = 0;
            $data['pay_period'] = 'negotiable';
        }
        $data['organization_id'] = ($data['organization_id'] ?? '') !== '' ? $data['organization_id'] : null;
        (new Task())->update((int)Request::input('id'), $data);
        (new Platform())->audit(auth()['id'], 'update', 'tasks', (int)Request::input('id'));
        Session::flash('success', 'Job updated.');
        redirect('tasks/show?id=' . (int)Request::input('id'));
    }

    public function apply(): void
    {
        $taskId = (int)Request::input('task_id');
        $cvPath = $this->storeUpload($_FILES['cv_file'] ?? null);
        $letterPath = $this->storeUpload($_FILES['letter_file'] ?? null);
        (new Task())->apply($taskId, auth()['id'], (string)Request::input('message'), (float)Request::input('bid_amount'), $cvPath, $letterPath);
        (new Platform())->audit(auth()['id'], 'apply', 'tasks', $taskId);
        Session::flash('success', 'Application submitted with your document(s).');
        redirect('tasks/show?id=' . $taskId);
    }

    public function respond(): void
    {
        $response = trim((string)Request::input('response'));
        if ($response === '') {
            Session::flash('error', 'Write a response before sending.');
            redirect('tasks/show?id=' . (int)Request::input('task_id'));
        }
        (new Task())->respond((int)Request::input('application_id'), $response);
        Session::flash('success', 'Response sent to the applicant.');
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
        $taskId = (int)Request::input('task_id');
        $taskModel = new Task();
        $taskModel->rate([
            'task_id' => $taskId,
            'reviewer_id' => auth()['id'],
            'reviewee_id' => (int)Request::input('reviewee_id'),
            'rating' => (int)Request::input('rating'),
            'review' => (string)Request::input('review'),
        ]);
        $payment = (new Payment())->forTask($taskId);
        if (!$payment) {
            $taskModel->completeTask($taskId);
        }
        Session::flash('success', 'Review saved.');
        redirect('tasks/show?id=' . $taskId);
    }

    public function fund(): void
    {
        $taskId = (int)Request::input('task_id');
        $task = (new Task())->find($taskId);
        if (!$task || auth()['id'] !== (int)$task['client_id'] || !$task['assigned_worker_id'] || $task['status'] === 'completed') {
            Session::flash('error', 'You can only fund escrow on a hired job you posted.');
            redirect('tasks/show?id=' . $taskId);
        }
        $amount = (float)Request::input('amount');
        if ($amount <= 0) {
            Session::flash('error', 'Enter a valid escrow amount.');
            redirect('tasks/show?id=' . $taskId);
        }
        $payment = new Payment();
        $wallet = $payment->clientSummary(auth()['id']);
        if ($wallet['available'] < $amount) {
            Session::flash('error', 'Insufficient wallet balance. You have ' . money(max(0, $wallet['available'])) . ' available to fund jobs — please deposit money into your wallet first.');
            redirect('wallet');
        }
        $payment->fund($taskId, auth()['id'], (int)$task['assigned_worker_id'], $amount, (string)Request::input('method', 'mobile_money'), (string)Request::input('provider_reference'));
        (new Platform())->audit(auth()['id'], 'fund', 'payments', $taskId);
        $fee = $payment->feeFor($amount);
        Session::flash('success', 'Escrow funded. ' . money($amount) . ' is held in escrow, with a ' . config('app.commission_label') . ' platform commission (UGX ' . number_format($fee) . ').');
        redirect('tasks/show?id=' . $taskId);
    }

    public function complete(): void
    {
        $taskId = (int)Request::input('task_id');
        $task = (new Task())->find($taskId);
        if (!$task) {
            Session::flash('error', 'Job not found.');
            redirect('tasks');
        }
        $userId = (int)auth()['id'];
        $isClient = $userId === (int)$task['client_id'];
        $isWorker = $userId === (int)$task['assigned_worker_id'];
        if (!$isClient && !$isWorker) {
            Session::flash('error', 'You can only confirm completion on a job you are part of.');
            redirect('tasks/show?id=' . $taskId);
        }
        $payment = (new Payment())->forTask($taskId);
        if (!$payment || $payment['status'] !== 'pending') {
            Session::flash('error', 'There is no escrow to release for this job.');
            redirect('tasks/show?id=' . $taskId);
        }
        $taskModel = new Task();
        if ($isClient) {
            if ($task['client_completed_at']) {
                Session::flash('info', 'You have already confirmed completion.');
                redirect('tasks/show?id=' . $taskId);
            }
            $taskModel->confirmClient($taskId);
        } else {
            if ($task['worker_completed_at']) {
                Session::flash('info', 'You have already marked this job as complete.');
                redirect('tasks/show?id=' . $taskId);
            }
            $taskModel->confirmWorker($taskId);
        }
        $task = $taskModel->find($taskId);
        $bothConfirmed = $task['worker_completed_at'] && $task['client_completed_at'];
        $otherId = $isClient ? (int)$task['assigned_worker_id'] : (int)$task['client_id'];
        $notify = new Notification();
        if ($bothConfirmed) {
            (new Payment())->release((int)$payment['id']);
            $taskModel->completeTask($taskId);
            (new Platform())->audit($userId, 'complete', 'tasks', $taskId);
            (new Platform())->audit($userId, 'release', 'payments', $taskId);
            $notify->create($userId, 'Job completed', 'The job "' . $task['title'] . '" is complete. Both parties confirmed, so the escrow of ' . money($payment['amount']) . ' has been released.', url('tasks/show?id=' . $taskId));
            $notify->create($otherId, 'Escrow released', 'Both you and the client confirmed completion of "' . $task['title'] . '". Your payment of ' . money((float)$payment['amount'] - (float)$payment['platform_fee']) . ' has been released and is ready to withdraw.', url('wallet'));
            Session::flash('success', 'Both parties confirmed completion — the escrow has been released and the job is complete.');
        } else {
            $notify->create($otherId, 'Completion confirmed', '"' . $task['title'] . '" was marked complete by ' . ($isClient ? 'the client' : 'the worker') . '. The escrow will be released automatically once both parties confirm the job is done.', url('tasks/show?id=' . $taskId));
            Session::flash('success', 'Completion confirmed. The escrow will be released automatically once the other party also confirms the job is done.');
        }
        redirect('tasks/show?id=' . $taskId);
    }

    private function storeUpload(?array $file): ?string
    {
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            return null;
        }
        $size = (int)($file['size'] ?? 0);
        if ($size <= 0 || $size > 5 * 1024 * 1024) {
            return null;
        }
        $allowed = ['application/pdf' => 'pdf', 'application/msword' => 'doc', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx'];
        $mime = (string)($file['type'] ?? '');
        if (!isset($allowed[$mime])) {
            return null;
        }
        $name = preg_replace('/[^A-Za-z0-9._-]/', '-', pathinfo((string)$file['name'], PATHINFO_FILENAME));
        $name = substr($name, 0, 60) . '-' . bin2hex(random_bytes(4)) . '.' . $allowed[$mime];
        $dir = BASE_PATH . '/storage/uploads/documents';
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        if (!move_uploaded_file($file['tmp_name'], $dir . '/' . $name)) {
            return null;
        }
        return 'uploads/documents/' . $name;
    }
}
