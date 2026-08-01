<div class="dash-hero">
    <div>
        <h1>Good day, <?= e(auth()['name'] ?? 'there') ?> 👋</h1>
        <p>Here's what's happening with your tasks in <?= e(date('F Y')) ?>.</p>
    </div>
    <div class="dash-hero-actions">
        <a class="dash-btn dash-btn-ghost" href="<?= url('tasks') ?>"><i class="bi bi-list-task"></i> My tasks</a>
        <button type="button" class="dash-btn dash-btn-primary" data-post-task data-post-url="<?= url('tasks/create-dialog') ?>"><i class="bi bi-plus-lg"></i> Post a task</button>
    </div>
</div>

<div class="dash-stats">
    <div class="dash-stat">
        <div class="ds-icon ds-blue"><i class="bi bi-file-earmark-text"></i></div>
        <div class="ds-label">Total posted</div>
        <div class="ds-value"><?= (int)($stats['posted'] ?? 0) ?></div>
    </div>
    <div class="dash-stat">
        <div class="ds-icon ds-amber"><i class="bi bi-inbox"></i></div>
        <div class="ds-label">Open tasks</div>
        <div class="ds-value"><?= (int)($stats['open'] ?? 0) ?></div>
    </div>
    <div class="dash-stat">
        <div class="ds-icon ds-violet"><i class="bi bi-person-gear"></i></div>
        <div class="ds-label">In progress</div>
        <div class="ds-value"><?= (int)($stats['in_progress'] ?? 0) ?></div>
    </div>
    <div class="dash-stat">
        <div class="ds-icon ds-green"><i class="bi bi-check2-circle"></i></div>
        <div class="ds-label">Completed</div>
        <div class="ds-value"><?= (int)($stats['completed'] ?? 0) ?></div>
    </div>
    <div class="dash-stat">
        <div class="ds-icon ds-rose"><i class="bi bi-cash-stack"></i></div>
        <div class="ds-label">Total budget</div>
        <div class="ds-value"><?= money($stats['budget'] ?? 0) ?></div>
    </div>
</div>

<div class="dash-grid dash-grid-main">
    <div class="dash-panel">
        <div class="dash-panel-head">
            <h3><i class="bi bi-list-task"></i> My posted jobs</h3>
            <a href="<?= url('tasks') ?>">View all</a>
        </div>
        <?php if (empty($tasks)): ?>
            <div class="dash-empty">
                <i class="bi bi-inbox"></i>
                You haven't posted any tasks yet.
            </div>
        <?php else: ?>
            <ul class="dash-task-list">
                <?php foreach (array_slice($tasks, 0, 5) as $t): ?>
                    <li class="dash-task">
                        <div class="dash-task-icon"><i class="bi bi-<?= e($t['icon'] ?: 'hammer') ?>"></i></div>
                        <div class="dash-task-body">
                            <strong><?= e($t['title']) ?></strong>
                            <small><i class="bi bi-geo-alt"></i> <?= e($t['location']) ?> · <?= (int)$t['applications_count'] ?> applicant(s)</small>
                        </div>
                        <span class="dash-pill dash-pill-<?= e($t['status']) ?>"><?= e(str_replace('_', ' ', $t['status'])) ?></span>
                        <div class="dash-task-budget"><?= money($t['budget']) ?></div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>

    <div class="dash-panel">
        <div class="dash-panel-head">
            <h3><i class="bi bi-people"></i> Recent applicants</h3>
            <a href="<?= url('tasks') ?>">Review</a>
        </div>
        <?php if (empty($applications)): ?>
            <div class="dash-empty"><i class="bi bi-person-plus"></i>No applications yet. Keep your tasks posted to attract workers.</div>
        <?php else: ?>
            <ul class="dash-task-list">
                <?php foreach ($applications as $a): ?>
                    <li class="dash-task">
                        <div class="dash-task-icon ds-blue"><i class="bi bi-person"></i></div>
                        <div class="dash-task-body">
                            <strong><?= e($a['worker_name']) ?></strong>
                            <small>for "<?= e($a['task_title']) ?>"</small>
                        </div>
                        <span class="dash-pill dash-pill-<?= e($a['status'] === 'pending' ? 'pending' : $a['status']) ?>"><?= e($a['status']) ?></span>
                        <div class="dash-task-budget"><?= money($a['bid_amount']) ?></div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>

    <div class="dash-panel">
        <div class="dash-panel-head">
            <h3><i class="bi bi-bell"></i> Notifications</h3>
        </div>
        <?php if (empty($notifications)): ?>
            <div class="dash-empty"><i class="bi bi-bell-slash"></i>You're all caught up.</div>
        <?php else: ?>
            <ul class="dash-notice-list">
                <?php foreach (array_slice($notifications, 0, 5) as $n): ?>
                    <li class="dash-notice">
                        <span class="dash-notice-dot"></span>
                        <div class="dash-notice-body">
                            <strong><?= e($n['title']) ?></strong>
                            <span><?= e($n['body']) ?></span>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</div>
