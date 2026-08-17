<?php
$__total = max(1, (int)$stats['tasks']);
$__totalRevenue = max(0.01, (float)$stats['revenue']);
$__totalUsers = max(1, (int)$stats['users']);
$__totalWorkers = max(1, (int)$stats['workers']);
$__tasksPct = round((float)$monthly['tasks'] / $__total * 100);
$__revenuePct = round((float)$monthly['revenue'] / $__totalRevenue * 100);
$__usersPct = round((float)$monthly['users'] / $__totalUsers * 100);
$__workersPct = round((float)$monthly['workers'] / $__totalWorkers * 100);
$__pending = $pendingTasks ?? [];
$__statusColors = ['completed' => '#22C55E', 'open' => '#F59E0B', 'pending_approval' => '#EF4444', 'in_progress' => '#3B82F6', 'assigned' => '#8B5CF6', 'cancelled' => '#EF4444', 'rejected' => '#EF4444', 'archived' => '#8A8A8A'];
$__catColors = ['#65CB3B', '#3B82F6', '#22C55E', '#EF4444', '#8B5CF6'];
$__hour = (int)date('G');
$__greet = $__hour < 12 ? 'Good morning' : ($__hour < 18 ? 'Good afternoon' : 'Good evening');
$__adminName = trim(explode(' ', auth()['name'] ?? 'Admin')[0]);
$__rev = max(0, (float)$stats['revenue']);
$__revFmt = function (float $n): string {
    if ($n >= 1000000) {
        return 'UGX ' . rtrim(rtrim(number_format($n / 1000000, 2, '.', ''), '0'), '.') . 'M';
    }
    if ($n >= 1000) {
        return 'UGX ' . rtrim(rtrim(number_format($n / 1000, 1, '.', ''), '0'), '.') . 'K';
    }
    return 'UGX ' . number_format($n);
};
?>
<div class="dash-pagehead">
    <div>
        <h1 class="dash-greet"><?= e($__greet) ?>, <?= e($__adminName) ?></h1>
        <p class="dash-sub">Here's what's happening across your platform · <?= e(date('D, M j, Y')) ?></p>
    </div>
    <div class="dash-actions">
        <a href="<?= url('admin/reports') ?>" class="btn btn-soft-secondary"><i class="bi bi-file-earmark-bar-graph me-1"></i>Reports</a>
        <a href="<?= url('admin/tasks') ?>" class="btn btn-primary"><i class="bi bi-list-check me-1"></i>Manage tasks</a>
    </div>
</div>

<?php if ((int)$stats['approvals'] > 0): ?>
    <div class="alert alert-warning d-flex flex-wrap align-items-center gap-2 mb-4" role="alert">
        <i class="bi bi-shield-exclamation fs-5"></i>
        <strong class="me-1"><?= e($stats['approvals']) ?> job<?= (int)$stats['approvals'] === 1 ? '' : 's' ?> pending approval.</strong>
        <a href="<?= url('admin/tasks?status=pending_approval') ?>" class="btn btn-sm btn-warning ms-auto">Review now</a>
    </div>
<?php endif; ?>

<?php if ((int)$stats['payouts_pending'] > 0): ?>
    <div class="alert alert-success d-flex flex-wrap align-items-center gap-2 mb-4" role="alert">
        <i class="bi bi-cash-coin fs-5"></i>
        <strong class="me-1"><?= e($stats['payouts_pending']) ?> payout<?= (int)$stats['payouts_pending'] === 1 ? '' : 's' ?> awaiting release.</strong>
        <a href="<?= url('admin/payouts') ?>" class="btn btn-sm btn-success ms-auto">Review payouts</a>
    </div>
<?php endif; ?>

<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card h-100">
            <div class="stat-top">
                <span class="icon-chip icon-chip-primary"><i class="bi bi-list-task"></i></span>
                <span class="stat-badge"><i class="bi bi-arrow-up"></i><?= e($__tasksPct) ?>%</span>
            </div>
            <div class="stat-value"><?= number_format((int)$stats['tasks']) ?></div>
            <div class="stat-title">Total Tasks</div>
            <div class="stat-sub">Posted this month</div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card stat-accent-info h-100">
            <div class="stat-top">
                <span class="icon-chip icon-chip-info"><i class="bi bi-cash-stack"></i></span>
                <span class="stat-badge"><i class="bi bi-arrow-up"></i><?= e($__revenuePct) ?>%</span>
            </div>
            <div class="stat-value" title="<?= e(money($__rev)) ?>"><?= e($__revFmt($__rev)) ?></div>
            <div class="stat-title">Revenue</div>
            <div class="stat-sub">Earned this month</div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card stat-accent-purple h-100">
            <div class="stat-top">
                <span class="icon-chip icon-chip-purple"><i class="bi bi-people"></i></span>
                <span class="stat-badge"><i class="bi bi-arrow-up"></i><?= e($__usersPct) ?>%</span>
            </div>
            <div class="stat-value"><?= number_format((int)$stats['users']) ?></div>
            <div class="stat-title">Total Clients</div>
            <div class="stat-sub">Registered this month</div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card stat-card stat-accent-gold h-100">
            <div class="stat-top">
                <span class="icon-chip icon-chip-warning"><i class="bi bi-person-gear"></i></span>
                <span class="stat-badge"><i class="bi bi-arrow-up"></i><?= e($__workersPct) ?>%</span>
            </div>
            <div class="stat-value"><?= number_format((int)$stats['workers']) ?></div>
            <div class="stat-title">Total Workers</div>
            <div class="stat-sub">Active this month</div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-xl-7">
        <div class="card h-100">
            <div class="card-body">
                <div class="chart-head">
                    <div><h2 class="card-title mb-0">Task Overview</h2><span class="card-sub">Posted vs completed per month</span></div>
                    <span class="tk-count-chip"><i class="bi bi-list-task"></i> <?= number_format((int)$stats['tasks']) ?> total</span>
                </div>
                <div class="chart-box"><canvas id="tkTasksChart"></canvas></div>
            </div>
        </div>
    </div>
    <div class="col-xl-5">
        <div class="card h-100">
            <div class="card-body">
                <div class="chart-head">
                    <div><h2 class="card-title mb-0">Task Status</h2><span class="card-sub">Current state of all jobs</span></div>
                </div>
                <div class="chart-box"><canvas id="tkStatusChart"></canvas></div>
                <div class="chart-legend">
                    <?php foreach (($series['success_rate'] ?? []) as $s): ?>
                        <div class="chart-legend-item">
                            <span class="legend-swatch" style="background:<?= $__statusColors[$s['label']] ?? '#8A8A8A' ?>"></span>
                            <span><?= e(str_replace('_', ' ', $s['label'])) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-xl-6">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-end justify-content-between gap-3 mb-2">
                    <div><h2 class="card-title mb-0">Recent Tasks</h2><span class="card-sub">Latest jobs posted on the platform</span></div>
                    <a href="<?= url('admin/tasks') ?>" class="btn btn-soft-secondary btn-sm"><i class="bi bi-arrow-right me-1"></i>All tasks</a>
                </div>
                <div class="list-rows">
                    <?php if (!$recentTasks): ?>
                        <div class="py-5 text-center text-muted">No recent tasks</div>
                    <?php endif; ?>
                    <?php foreach ($recentTasks as $task): ?>
                        <div class="list-row">
                            <div class="d-flex align-items-center gap-3 min-w-0">
                                <span class="avatar-initials"><?= e(initials($task['client'])) ?></span>
                                <div class="list-row-main">
                                    <div class="list-row-title"><a href="<?= url('tasks/show?id=' . (int)$task['id']) ?>"><?= e($task['title']) ?></a></div>
                                    <div class="list-row-sub"><?= e($task['client']) ?> · <?= e($task['category']) ?> · <?= e(date('M j', strtotime($task['due_at']))) ?></div>
                                </div>
                            </div>
                            <div class="list-row-side">
                                <div class="list-row-amount"><?= money($task['budget']) ?></div>
                                <div><span class="badge bg-<?= task_status_pill($task['status']) ?>-subtle text-<?= task_status_pill($task['status']) ?>"><?= e(str_replace('_', ' ', $task['status'])) ?></span></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-6">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-end justify-content-between gap-3 mb-2">
                    <div><h2 class="card-title mb-0">Pending Approvals</h2><span class="card-sub">Jobs waiting for your review</span></div>
                    <span class="tk-count-chip"><i class="bi bi-shield-exclamation"></i> <?= count($__pending) ?></span>
                </div>
                <?php if (!$__pending): ?>
                    <div class="py-5 text-center text-muted">No pending approvals</div>
                <?php endif; ?>
                <?php foreach ($__pending as $task): ?>
                    <div class="approval-row">
                        <div class="d-flex align-items-center gap-3 min-w-0">
                            <span class="avatar-initials"><?= e(initials($task['client'])) ?></span>
                            <div class="min-w-0">
                                <div class="list-row-title"><?= e($task['title']) ?></div>
                                <div class="list-row-sub"><?= e($task['client']) ?> · <?= e($task['category']) ?></div>
                            </div>
                        </div>
                        <form method="post" action="<?= url('admin/tasks/approval') ?>" class="d-flex align-items-center gap-2 flex-shrink-0">
                            <?= csrf_field() ?>
                            <input type="hidden" name="task_id" value="<?= e($task['id']) ?>">
                            <button type="submit" name="action" value="approve" class="pill-btn pill-btn-icon" title="Approve this job"><i class="bi bi-check-lg"></i></button>
                            <button type="submit" name="action" value="reject" class="pill-btn pill-btn-danger pill-btn-icon" title="Reject this job"><i class="bi bi-x-lg"></i></button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-end justify-content-between gap-3 mb-2">
                    <div><h2 class="card-title mb-0">Payout Queue</h2><span class="card-sub">Released earnings waiting to be paid to workers</span></div>
                    <span class="tk-count-chip"><i class="bi bi-shield-lock"></i> <?= e($__revFmt(max(0, (float)$stats['escrow']))) ?> in escrow</span>
                </div>
                <?php if (empty($payouts)): ?>
                    <div class="py-5 text-center text-muted">No payouts waiting</div>
                <?php else: ?>
                    <div class="list-rows">
                        <?php foreach (array_slice($payouts, 0, 5) as $p): ?>
                            <div class="list-row">
                                <div class="d-flex align-items-center gap-3 min-w-0">
                                    <span class="avatar-initials"><?= e(initials($p['worker'])) ?></span>
                                    <div class="list-row-main">
                                        <div class="list-row-title"><?= e($p['task_title']) ?></div>
                                        <div class="list-row-sub"><?= e($p['worker']) ?> · <?= e($p['client']) ?> · <?= money($p['platform_fee']) ?> commission</div>
                                    </div>
                                </div>
                                <div class="list-row-side">
                                    <div class="list-row-amount"><?= money((float)$p['amount'] - (float)$p['platform_fee']) ?></div>
                                    <form method="post" action="<?= url('admin/payouts/mark') ?>" class="d-inline-flex">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="payment_id" value="<?= e($p['id']) ?>">
                                        <button type="submit" class="pill-btn pill-btn-icon" title="Mark as paid"><i class="bi bi-check-lg"></i></button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-xl-7">
        <div class="card h-100">
            <div class="card-body">
                <div class="chart-head">
                    <div><h2 class="card-title mb-0">New Users</h2><span class="card-sub">New registrations per month</span></div>
                    <span class="tk-count-chip"><i class="bi bi-person-plus"></i> <?= number_format((int)$stats['users']) ?> total</span>
                </div>
                <div class="chart-box"><canvas id="tkUsersChart"></canvas></div>
            </div>
        </div>
    </div>
    <div class="col-xl-5">
        <div class="card h-100">
            <div class="card-body">
                <div class="chart-head">
                    <div><h2 class="card-title mb-0">Top Categories</h2><span class="card-sub">Most posted task categories</span></div>
                </div>
                <div class="chart-box"><canvas id="tkCatsChart"></canvas></div>
                <div class="chart-legend">
                    <?php foreach (($series['top_categories'] ?? []) as $i => $s): ?>
                        <div class="chart-legend-item">
                            <span class="legend-swatch" style="background:<?= $__catColors[$i % count($__catColors)] ?>"></span>
                            <span><?= e($s['label']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <div class="chart-head">
                    <div><h2 class="card-title mb-0">Monthly Revenue</h2><span class="card-sub">Revenue earned from completed jobs</span></div>
                    <span class="tk-count-chip"><i class="bi bi-cash-stack"></i> <?= e($__revFmt($__rev)) ?></span>
                </div>
                <div class="chart-box"><canvas id="tkRevenueChart"></canvas></div>
            </div>
        </div>
    </div>
</div>

<script>window.__dashSeries = <?= json_encode($series) ?>;</script>
