<div class="table-responsive">
<table class="table table-hover data-table align-middle<?= !empty($__noTableSearch) ? ' dt-no-search' : '' ?>">
    <thead><tr><th>Job</th><th>Category</th><th>Organisation</th><th>Location</th><th>Pay</th><th>Status</th><th>Applications</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($tasks as $task): ?>
        <tr>
            <td><strong><?= e($task['title']) ?></strong><br><small><?= e($task['client']) ?></small></td>
            <td><i class="bi <?= e($task['icon'] ?? 'bi-briefcase') ?>"></i> <?= e($task['category']) ?></td>
            <td><?= $task['organization'] ? e($task['organization']) : '<span class="text-muted">—</span>' ?></td>
            <td><?= e($task['location']) ?></td>
            <td><span class="badge text-bg-<?= $task['job_type'] === 'volunteer' ? 'info' : 'success' ?>"><?= e(job_pay_text($task)) ?></span></td>
            <td><span class="badge text-bg-<?= task_status_pill((string)$task['status']) ?>"><?= e(str_replace('_', ' ', (string)$task['status'])) ?></span></td>
            <td><?= e($task['applications_count'] ?? 0) ?></td>
            <td class="text-end">
                <?php if (($task['status'] ?? '') === 'pending_approval'): ?>
                    <form method="post" action="<?= url('admin/tasks/approval') ?>" class="d-inline-flex align-items-center gap-1">
                        <?= csrf_field() ?>
                        <input type="hidden" name="task_id" value="<?= e($task['id']) ?>">
                        <button type="submit" name="action" value="approve" class="btn btn-sm btn-success" title="Approve"><i class="bi bi-check-lg"></i> Approve</button>
                        <button type="submit" name="action" value="reject" class="btn btn-sm btn-danger" title="Reject"><i class="bi bi-x-lg"></i> Reject</button>
                    </form>
                <?php else: ?>
                    <a class="btn btn-sm btn-outline-primary" href="<?= url('tasks/show?id=' . $task['id']) ?>" data-task-open>Open</a>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>