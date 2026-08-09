<div class="dash-hero">
    <div>
        <h1>Hey, <?= e(trim(explode(' ', auth()['name'] ?? 'there')[0])) ?></h1>
        <p><?= e(date('l, d F Y')) ?></p>
    </div>
    <div class="dash-hero-actions">
        <a class="dash-btn dash-btn-primary" href="<?= url('tasks') ?>"><i class="bi bi-search"></i> Browse jobs</a>
        <a class="dash-btn dash-btn-ghost" href="<?= url('profile') ?>#worker"><i class="bi bi-sliders"></i> Set availability</a>
    </div>
</div>

<div class="dash-stats">
    <?php foreach ($metrics as $m): ?>
        <div class="dash-stat">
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
                <span class="dc-label">Hired now</span>
                <div class="dc-value"><strong><?= (int)($hired ?? 0) ?></strong></div>
            </div>
        </div>
        <div class="dash-chart-box"><canvas id="tkMainChart"></canvas></div>
    </div>

    <div class="dash-panel">
        <div class="dash-panel-head">
            <div>
                <h3>Top Categories</h3>
                <span class="dash-panel-sub">Open jobs by category</span>
            </div>
        </div>
        <div class="dash-chart-box dash-donut-box"><canvas id="tkCatsChart"></canvas></div>
        <?php if (empty($series['categories'])): ?>
            <div class="dash-empty">No open jobs yet</div>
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
            <h3><i class="bi bi-briefcase"></i> Jobs for you</h3>
            <a href="<?= url('tasks') ?>">View all</a>
        </div>
        <?php if (empty($tasks)): ?>
            <div class="dash-empty"><i class="bi bi-inbox"></i>No open jobs right now — check back soon.</div>
        <?php else: ?>
            <ul class="dash-task-list">
                <?php foreach (array_slice($tasks, 0, 5) as $t): ?>
                    <li class="dash-task">
                        <div class="dash-task-icon"><i class="bi bi-<?= e($t['icon'] ?: 'hammer') ?>"></i></div>
                        <div class="dash-task-body">
                            <strong><?= e($t['title']) ?></strong>
                            <small><i class="bi bi-geo-alt"></i> <?= e($t['location']) ?> · <?= e($t['client']) ?></small>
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
            <h3><i class="bi bi-send"></i> My applications</h3>
            <a href="<?= url('chat') ?>">Chat</a>
        </div>
        <?php if (empty($applications)): ?>
            <div class="dash-empty"><i class="bi bi-cursor"></i>You haven't applied to any jobs yet.</div>
        <?php else: ?>
            <ul class="dash-task-list">
                <?php foreach ($applications as $a): ?>
                    <li class="dash-task">
                        <div class="dash-task-icon ds-violet"><i class="bi bi-file-earmark-text"></i></div>
                        <div class="dash-task-body">
                            <strong><?= e($a['task_title']) ?></strong>
                            <small>Bid <?= money($a['bid_amount']) ?> · <?= e($a['category'] ?? 'Task') ?></small>
                        </div>
                        <span class="dash-pill dash-pill-<?= e($a['status']) ?>"><?= e($a['status']) ?></span>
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

<div class="dash-panels-2">
    <div class="dash-panel">
        <div class="dash-panel-head">
            <h3><i class="bi bi-person-badge"></i> Worker profile</h3>
            <a href="<?= url('profile') ?>#worker">Edit</a>
        </div>
        <div class="dash-verif">
            <i class="bi bi-shield-check"></i>
            <div class="dash-verif-body">
                <strong>Verification status</strong>
                <small>Required to win larger contracts</small>
            </div>
            <?php $vs = $profile['verification_status'] ?? 'pending'; ?>
            <span class="dash-verif-badge <?= e($vs === 'verified' ? 'verified' : ($vs === 'rejected' ? 'rejected' : 'pending')) ?>"><?= e($vs) ?></span>
        </div>
        <div class="dash-rate-row">
            <div class="dash-rate-cell">
                <small>Availability</small>
                <strong><?= e(ucfirst(str_replace('_', ' ', $profile['availability_status'] ?? 'available'))) ?></strong>
            </div>
            <div class="dash-rate-cell">
                <small>Hourly rate</small>
                <strong><?= $profile['hourly_rate'] ? money($profile['hourly_rate']) . '/hr' : '—' ?></strong>
            </div>
            <div class="dash-rate-cell">
                <small>Experience</small>
                <strong><?= (int)($profile['experience_years'] ?? 0) ?> years</strong>
            </div>
            <div class="dash-rate-cell">
                <small>Portfolio</small>
                <strong><?= $profile['portfolio_url'] ? 'Linked' : 'Not set' ?></strong>
            </div>
        </div>
    </div>
</div>

<script>window.__dashSeries = <?= json_encode($series) ?>;</script>
