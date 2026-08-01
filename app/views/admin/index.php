<?php
$__hour = (int)date('G');
$__greeting = $__hour < 12 ? 'Good morning' : ($__hour < 18 ? 'Good afternoon' : 'Good evening');
$__total = max(1, (int)$stats['tasks']);
?>
<div class="dash-wrap">

    <div class="dash-welcome">
        <div>
            <h2 class="dash-greet"><?= e($__greeting) ?>, <?= e(auth()['name'] ?? 'Admin') ?></h2>
            <p class="dash-sub">Here is what is happening at Banda CTMS today, <?= e(date('l, F j')) ?>.</p>
        </div>
        <div class="dash-tools">
            <a class="btn btn-light" href="<?= url('admin/reports') ?>"><i class="bi bi-download me-1"></i>Reports</a>
            <a class="btn btn-primary" href="<?= url('admin/tasks') ?>"><i class="bi bi-list-task me-1"></i>All Tasks</a>
        </div>
    </div>

    <div class="stat-cards">
        <div class="dash-card stat-item">
            <div class="stat-icon stat-violet"><i class="bi bi-list-task"></i></div>
            <div class="stat-body">
                <span class="stat-label">Total Tasks</span>
                <strong class="stat-value"><?= e($stats['tasks']) ?></strong>
                <span class="stat-trend trend-up"><i class="bi bi-arrow-up-short"></i>+<?= e($monthly['tasks']) ?> this month</span>
            </div>
            <span class="stat-spark stat-violet"><?= round($stats['completed'] / $__total * 100) ?>% done</span>
        </div>
        <div class="dash-card stat-item">
            <div class="stat-icon stat-gold"><i class="bi bi-cash-stack"></i></div>
            <div class="stat-body">
                <span class="stat-label">Revenue</span>
                <strong class="stat-value"><?= money($stats['revenue']) ?></strong>
                <span class="stat-trend trend-up"><i class="bi bi-arrow-up-short"></i><?= money($monthly['revenue']) ?> this month</span>
            </div>
            <span class="stat-spark stat-gold"><i class="bi bi-graph-up-arrow"></i> fees</span>
        </div>
        <div class="dash-card stat-item">
            <div class="stat-icon stat-indigo"><i class="bi bi-people"></i></div>
            <div class="stat-body">
                <span class="stat-label">Users</span>
                <strong class="stat-value"><?= e($stats['users']) ?></strong>
                <span class="stat-trend trend-up"><i class="bi bi-arrow-up-short"></i>+<?= e($monthly['users']) ?> this month</span>
            </div>
            <span class="stat-spark stat-indigo"><i class="bi bi-person-plus"></i> new</span>
        </div>
        <div class="dash-card stat-item">
            <div class="stat-icon stat-teal"><i class="bi bi-person-check"></i></div>
            <div class="stat-body">
                <span class="stat-label">Workers</span>
                <strong class="stat-value"><?= e($stats['workers']) ?></strong>
                <span class="stat-trend trend-up"><i class="bi bi-arrow-up-short"></i>+<?= e($monthly['workers']) ?> this month</span>
            </div>
            <span class="stat-spark stat-teal"><i class="bi bi-briefcase"></i> active</span>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-lg-8">
            <div class="dash-card panel">
                <div class="panel-head">
                    <div>
                        <h3>Task Overview</h3>
                        <span class="panel-sub">Jobs posted over the last 12 months</span>
                    </div>
                    <div class="panel-legend"><span class="legend-dot legend-green"></span>Jobs posted</div>
                </div>
                <div class="panel-body"><canvas id="tkTasksChart" height="120"></canvas></div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="dash-card panel">
                <div class="panel-head">
                    <div>
                        <h3>Task Status</h3>
                        <span class="panel-sub">Distribution by status</span>
                    </div>
                </div>
                <div class="panel-body"><canvas id="tkStatusChart" height="160"></canvas></div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-lg-7">
            <div class="dash-card panel">
                <div class="panel-head">
                    <div>
                        <h3>New Users</h3>
                        <span class="panel-sub">Signups over the last 12 months</span>
                    </div>
                    <div class="panel-legend"><span class="legend-dot legend-indigo"></span>Users</div>
                </div>
                <div class="panel-body"><canvas id="tkUsersChart" height="120"></canvas></div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="dash-card panel">
                <div class="panel-head">
                    <div>
                        <h3>Top Categories</h3>
                        <span class="panel-sub">By task count</span>
                    </div>
                </div>
                <div class="panel-body"><canvas id="tkCatsChart" height="120"></canvas></div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-12">
            <div class="dash-card panel">
                <div class="panel-head">
                    <div>
                        <h3>Monthly Revenue</h3>
                        <span class="panel-sub">Platform fees over the last 12 months</span>
                    </div>
                    <div class="panel-legend"><span class="legend-dot legend-gold"></span>Revenue (UGX)</div>
                </div>
                <div class="panel-body"><canvas id="tkRevenueChart" height="100"></canvas></div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="dash-card panel">
                <div class="panel-head">
                    <div>
                        <h3>Recent Tasks</h3>
                        <span class="panel-sub">Latest jobs across the community</span>
                    </div>
                    <a class="btn btn-sm btn-light" href="<?= url('admin/tasks') ?>">View all</a>
                </div>
                <div class="panel-body panel-body-flush">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle tk-table mb-0">
                            <thead>
                                <tr><th>Task</th><th>Category</th><th>Priority</th><th>Progress</th><th>Budget</th><th>Status</th></tr>
                            </thead>
                            <tbody>
                            <?php foreach ($recentTasks as $task): $priority = task_priority($task['budget']); ?>
                                <tr>
                                    <td>
                                        <a class="tk-task-title" href="<?= url('tasks/show?id=' . (int)$task['id']) ?>"><?= e($task['title']) ?></a>
                                        <span class="tk-task-meta"><?= e($task['client']) ?> &middot; due <?= e(date('M j', strtotime($task['due_at']))) ?></span>
                                    </td>
                                    <td><span class="cat-chip"><i class="bi <?= e($task['icon'] ?? 'bi-briefcase') ?>"></i><?= e($task['category']) ?></span></td>
                                    <td><span class="priority priority-<?= $priority[1] ?>"><?= $priority[0] ?></span></td>
                                    <td style="min-width:120px">
                                        <div class="progress tk-progress"><div class="progress-bar bg-<?= task_status_pill($task['status']) ?>" style="width:<?= task_progress($task['status']) ?>%"></div></div>
                                        <small class="tk-progress-label"><?= task_progress($task['status']) ?>%</small>
                                    </td>
                                    <td class="tk-budget"><?= money($task['budget']) ?></td>
                                    <td><span class="badge text-bg-<?= task_status_pill($task['status']) ?> tk-status"><?= e(str_replace('_', ' ', $task['status'])) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="dash-card panel">
                <div class="panel-head">
                    <div>
                        <h3>Top Communities</h3>
                        <span class="panel-sub">Active areas by task volume</span>
                    </div>
                </div>
                <div class="panel-body">
                    <?php $maxCommunity = max(1, ...array_map(fn($c) => (int)$c['total'], $communities ?: [['total' => 0]])); ?>
                    <?php foreach ($communities as $c): ?>
                        <div class="tk-community">
                            <div class="tk-community-head"><span><?= e($c['name']) ?></span><strong><?= e($c['total']) ?> tasks</strong></div>
                            <div class="progress tk-progress"><div class="progress-bar bg-primary" style="width:<?= round($c['total'] / $maxCommunity * 100) ?>%"></div></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>window.__dashSeries = <?= json_encode($series) ?>;</script>
