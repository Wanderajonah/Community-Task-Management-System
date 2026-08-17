<div class="dash-hero">
    <div>
        <h1>Hey, <?= e(trim(explode(' ', auth()['name'] ?? 'there')[0])) ?></h1>
        <p><?= e(date('l, d F Y')) ?></p>
    </div>
    <div class="dash-hero-actions">
        <a class="dash-btn dash-btn-ghost" href="<?= url('tasks') ?>"><i class="bi bi-list-task"></i> My tasks</a>
        <button type="button" class="dash-btn dash-btn-primary" data-post-task data-post-url="<?= url('tasks/create-dialog') ?>"><i class="bi bi-plus-lg"></i> Post a task</button>
    </div>
</div>

<div class="dash-stats">
    <?php foreach ($metrics as $m): ?>
        <div class="dash-stat ds-card-<?= e($m['tone']) ?>">
            <div class="ds-body">
                <span class="ds-icon <?= e($m['tone']) ?>"><i class="bi <?= e($m['icon']) ?>"></i></span>
                <div class="ds-title"><?= e($m['label']) ?></div>
                <div class="ds-value"><?= e($m['value']) ?></div>
            </div>
            <div class="ds-foot">
                <span class="ds-trend <?= (float)$m['change'] < 0 ? 'down' : 'up' ?>">
                    <i class="bi <?= (float)$m['change'] < 0 ? 'bi-arrow-down-right' : 'bi-arrow-up-right' ?>"></i>
                    <?= abs((float)$m['change']) ?>%
                </span>
                <span class="ds-vs">vs last period</span>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="dash-chart-row">
    <div class="dash-panel">
        <div class="dash-panel-head">
            <div>
                <h3><?= e($chart['title']) ?></h3>
                <span class="dash-panel-sub"><?= e($chart['subtitle']) ?></span>
            </div>
        </div>
        <div class="dash-chart-stats">
            <div class="dc-stat">
                <span class="dc-label"><?= e($chart['totalLabel']) ?></span>
                <div class="dc-value">
                    <strong><?= e($chart['totalValue']) ?></strong>
                    <span class="ds-trend <?= (float)$chart['totalChange'] < 0 ? 'down' : 'up' ?>">
                        <i class="bi <?= (float)$chart['totalChange'] < 0 ? 'bi-arrow-down-right' : 'bi-arrow-up-right' ?>"></i>
                        <?= abs((float)$chart['totalChange']) ?>%
                    </span>
                </div>
            </div>
            <div class="dc-stat">
                <span class="dc-label"><?= e($chart['total2Label']) ?></span>
                <div class="dc-value">
                    <strong><?= e($chart['total2Value']) ?></strong>
                    <span class="ds-trend <?= (float)$chart['total2Change'] < 0 ? 'down' : 'up' ?>">
                        <i class="bi <?= (float)$chart['total2Change'] < 0 ? 'bi-arrow-down-right' : 'bi-arrow-up-right' ?>"></i>
                        <?= abs((float)$chart['total2Change']) ?>%
                    </span>
                </div>
            </div>
            <div class="dc-stat dc-stat-muted">
                <span class="dc-label">Open</span>
                <div class="dc-value"><strong><?= (int)($open ?? 0) ?></strong></div>
            </div>
            <div class="dc-stat dc-stat-muted">
                <span class="dc-label">In progress</span>
                <div class="dc-value"><strong><?= (int)($in_progress ?? 0) ?></strong></div>
            </div>
        </div>
        <div class="dash-chart-box"><canvas id="tkMainChart"></canvas></div>
    </div>

    <div class="dash-panel">
        <div class="dash-panel-head">
            <div>
                <h3>Top Categories</h3>
                <span class="dash-panel-sub">By number of jobs</span>
            </div>
        </div>
        <div class="dash-chart-box dash-donut-box"><canvas id="tkCatsChart"></canvas></div>
        <?php if (empty($series['categories'])): ?>
            <div class="dash-empty">No categories yet</div>
        <?php else: ?>
            <ul class="dash-cat-list">
                <?php foreach ($series['categories'] as $i => $c): ?>
                    <li>
                        <span class="dcat-dot" style="background:<?= e(['#65CB3B', '#3da321', '#00652F', '#F59E0B', '#14b8a6'][$i % 5]) ?>"></span>
                        <span class="dcat-name"><?= e($c['label']) ?></span>
                        <span class="dcat-count"><?= (int)$c['value'] ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</div>

<div class="dash-panels-3">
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

<script>window.__dashSeries = <?= json_encode($series) ?>;</script>
