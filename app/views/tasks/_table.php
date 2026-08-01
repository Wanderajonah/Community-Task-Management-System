<div class="table-responsive">
<table class="table table-hover data-table align-middle">
    <thead><tr><th>Task</th><th>Category</th><th>Location</th><th>Budget</th><th>Status</th><th>Applications</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($tasks as $task): ?>
        <tr>
            <td><strong><?= e($task['title']) ?></strong><br><small><?= e($task['client']) ?></small></td>
            <td><i class="bi <?= e($task['icon'] ?? 'bi-briefcase') ?>"></i> <?= e($task['category']) ?></td>
            <td><?= e($task['location']) ?></td>
            <td><?= money($task['budget']) ?></td>
            <td><span class="badge text-bg-<?= $task['status']==='open'?'success':'secondary' ?>"><?= e($task['status']) ?></span></td>
            <td><?= e($task['applications_count'] ?? 0) ?></td>
            <td><a class="btn btn-sm btn-outline-primary" href="<?= url('tasks/show?id=' . $task['id']) ?>" data-task-open>Open</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
