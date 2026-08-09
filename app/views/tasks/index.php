<?php $__isWorker = has_role(['worker']); ?>
<div class="dash-hero">
    <div>
        <h1><?= $__isWorker ? 'Community Jobs' : 'My Tasks' ?></h1>
        <p><?= $__isWorker ? 'Browse, search and filter nearby Banda tasks.' : 'Review, track and manage the jobs you have posted.' ?></p>
    </div>
    <div class="dash-hero-actions">
        <?php if (!$__isWorker): ?>
        <button type="button" class="dash-btn dash-btn-primary" data-post-task data-post-url="<?= url('tasks/create-dialog') ?>"><i class="bi bi-plus-lg"></i> Post a Task</button>
        <?php endif; ?>
    </div>
</div>

<div class="dash-panel dash-filter-panel">
    <form class="dash-filters" method="get" action="<?= url('tasks') ?>">
        <div class="dash-search">
            <i class="bi bi-search"></i>
            <input type="search" name="q" value="<?= e(Request::input('q', '')) ?>" placeholder="Search title, details or location">
        </div>
        <select class="form-select" name="category_id">
            <option value="">All categories</option>
            <?php foreach ($categories as $c): ?><option value="<?= e($c['id']) ?>" <?= Request::input('category_id') == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
        </select>
        <select class="form-select" name="status">
            <option value="">All statuses</option>
            <?php $statuses = $__isWorker ? ['open', 'assigned', 'in_progress', 'completed'] : ['pending_approval', 'open', 'assigned', 'in_progress', 'completed', 'cancelled']; ?>
            <?php foreach ($statuses as $s): ?><option <?= Request::input('status') === $s ? 'selected' : '' ?>><?= e(str_replace('_', ' ', $s)) ?></option><?php endforeach; ?>
        </select>
        <select class="form-select" name="job_type">
            <option value="">All job types</option>
            <option value="paid" <?= Request::input('job_type') === 'paid' ? 'selected' : '' ?>>Paid jobs</option>
            <option value="volunteer" <?= Request::input('job_type') === 'volunteer' ? 'selected' : '' ?>>Volunteer</option>
        </select>
        <select class="form-select" name="organization_id">
            <option value="">All organisations</option>
            <?php foreach ($organizations as $o): ?><option value="<?= e($o['id']) ?>" <?= Request::input('organization_id') == $o['id'] ? 'selected' : '' ?>><?= e($o['name']) ?></option><?php endforeach; ?>
        </select>
        <button class="dash-btn dash-btn-primary" type="submit"><i class="bi bi-funnel"></i> Filter</button>
    </form>
</div>

<div class="dash-panel">
    <div class="dash-panel-head">
        <h3><i class="bi bi-list-task"></i> Jobs <?php if (!empty($tasks)): ?><span class="dash-count"><?= count($tasks) ?></span><?php endif; ?></h3>
        <span class="dash-panel-meta">Latest community tasks</span>
    </div>
    <?php if (empty($tasks)): ?>
        <div class="dash-empty">
            <i class="bi bi-inbox"></i>
            No jobs match your filters. Try widening your search.
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table dash-table dash-table-jobs data-table dt-no-search align-middle">
                <thead>
                    <tr><th class="dash-col-title">Job</th><th class="dash-col-cat">Category</th><th class="dash-col-org">Organisation</th><th class="dash-col-loc">Location</th><th class="dash-col-pay">Pay</th><th>Status</th><th>Applications</th><th></th></tr>
                </thead>
                <tbody>
                <?php foreach ($tasks as $task): ?>
                    <tr>
                        <td>
                            <div class="dash-task-name">
                                <span class="dash-task-icon-sm"><i class="bi bi-<?= e($task['icon'] ?? 'hammer') ?>"></i></span>
                                <div>
                                    <a href="<?= url('tasks/show?id=' . (int)$task['id']) ?>" title="<?= e($task['title']) ?>"><?= e($task['title']) ?></a>
                                    <small>by <?= e($task['client']) ?></small>
                                </div>
                            </div>
                        </td>
                        <td class="dash-col-cat" title="<?= e($task['category']) ?>"><?= e($task['category']) ?></td>
                        <td class="dash-col-org" title="<?= e($task['organization']) ?>"><?= $task['organization'] ? e($task['organization']) : '<span class="text-muted">—</span>' ?></td>
                        <td class="dash-col-loc" title="<?= e($task['location']) ?>"><i class="bi bi-geo-alt"></i> <?= e($task['location']) ?></td>
                        <td class="dash-col-pay">
                            <span class="dash-pill dash-pill-<?= $task['job_type'] === 'volunteer' ? 'volunteer' : 'paid' ?>"><?= e(job_pay_short($task)) ?></span>
                        </td>
                        <td><span class="dash-pill dash-pill-<?= e($task['status']) ?>"><?= e(str_replace('_', ' ', $task['status'])) ?></span></td>
                        <td><span class="dash-apps"><i class="bi bi-people"></i> <?= (int)($task['applications_count'] ?? 0) ?></span></td>
                        <td><a class="dash-btn dash-btn-ghost dash-btn-sm" href="<?= url('tasks/show?id=' . (int)$task['id']) ?>">View</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php if (!has_role(['worker'])): ?>
<div class="dash-panel">
    <div class="dash-panel-head">
        <h3><i class="bi bi-person-hearts"></i> Popular Workers <?php if (!empty($workers)): ?><span class="dash-count"><?= count($workers) ?></span><?php endif; ?></h3>
        <span class="dash-panel-meta">Top-rated job seekers in Banda</span>
    </div>
    <?php if (empty($workers)): ?>
        <div class="dash-empty">
            <i class="bi bi-people"></i>
            No rated workers yet. Popular workers appear here once they complete jobs and earn reviews.
        </div>
    <?php else: ?>
        <div class="dash-panel-body">
            <div class="row g-3 px-3 py-3">
                <?php foreach ($workers as $w): ?>
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="worker-card">
                            <div class="worker-avatar">
                                <?php if (!empty($w['avatar'])): ?><img src="<?= e($w['avatar']) ?>" alt=""><?php else: ?><span><?= e(initials($w['name'])) ?></span><?php endif; ?>
                                <?php if (($w['verification_status'] ?? '') === 'verified'): ?><span class="worker-verified"><i class="bi bi-patch-check-fill"></i></span><?php endif; ?>
                            </div>
                            <div class="worker-info">
                                <strong><?= e($w['name']) ?></strong>
                                <div class="worker-rating">
                                    <i class="bi bi-star-fill"></i> <?= number_format((float)$w['rating'], 1) ?>
                                    <span>(<?= (int)$w['rating_count'] ?>)</span>
                                </div>
                                <div class="worker-stats">
                                    <span><i class="bi bi-check-circle"></i> <?= (int)$w['completed_jobs'] ?> jobs done</span>
                                    <?php if ((float)$w['hourly_rate'] > 0): ?><span><i class="bi bi-cash-coin"></i> <?= e(money($w['hourly_rate'])) ?>/hr</span><?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php endif; ?>
