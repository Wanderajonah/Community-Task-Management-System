<?php $__wallet = $wallet ?? ['available' => 0, 'escrow' => 0, 'paid_out' => 0, 'total' => 0]; ?>
<div class="dash-hero">
    <div>
        <h1>Hey, <?= e(trim(explode(' ', auth()['name'] ?? 'there')[0])) ?></h1>
        <p><?= e(date('l, d F Y')) ?> · <?= (int)($done ?? 0) ?> job<?= (int)($done ?? 0) === 1 ? '' : 's' ?> completed</p>
    </div>
    <div class="dash-hero-actions">
        <a class="dash-btn dash-btn-ghost" href="<?= url('wallet') ?>"><i class="bi bi-wallet2"></i> My wallet</a>
        <a class="dash-btn dash-btn-primary" href="<?= url('tasks') ?>"><i class="bi bi-search"></i> Browse jobs</a>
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
                <span class="dc-label">Hired now</span>
                <div class="dc-value"><strong><?= (int)($hired ?? 0) ?></strong></div>
            </div>
        </div>
        <div class="dash-chart-box"><canvas id="tkMainChart"></canvas></div>
    </div>

    <div class="dash-panel">
        <div class="dash-panel-head">
            <h3><i class="bi bi-wallet2"></i> Wallet snapshot</h3>
            <a href="<?= url('wallet') ?>">Details</a>
        </div>
        <div class="dash-panel-pad">
            <div class="wallet-hero">
                <span class="ds-icon ds-green"><i class="bi bi-cash-stack"></i></span>
                <div>
                    <div class="ds-title">Available balance</div>
                    <div class="ds-value"><?= money($__wallet['available']) ?></div>
                </div>
            </div>
            <div class="wallet-cols">
                <div class="wallet-col">
                    <small>In escrow</small>
                    <strong><?= money($__wallet['escrow']) ?></strong>
                </div>
                <div class="wallet-col">
                    <small>Paid out</small>
                    <strong><?= money($__wallet['paid_out']) ?></strong>
                </div>
            </div>
            <a class="dash-btn dash-btn-primary" href="<?= url('wallet') ?>"><i class="bi bi-wallet2"></i> Open wallet</a>
        </div>
    </div>
</div>

<div class="dash-panel dash-panel-jobtable">
    <div class="dash-panel-head">
        <h3><i class="bi bi-briefcase"></i> Jobs available <?php if (!empty($tasks)): ?><span class="dash-count"><?= count($tasks) ?></span><?php endif; ?></h3>
        <a href="<?= url('tasks') ?>">View all</a>
    </div>
    <?php if (empty($tasks)): ?>
        <div class="dash-empty"><i class="bi bi-inbox"></i>No open jobs right now — check back soon.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table dash-table dash-table-jobs data-table dt-no-search align-middle">
                <thead>
                    <tr><th class="dash-col-title">Job</th><th class="dash-col-cat">Category</th><th class="dash-col-loc">Location</th><th class="dash-col-pay">Pay</th><th>Posted</th><th></th></tr>
                </thead>
                <tbody>
                <?php foreach ($tasks as $t): ?>
                    <tr>
                        <td>
                            <div class="dash-task-name">
                                <span class="dash-task-icon-sm"><i class="bi bi-<?= e($t['icon'] ?: 'hammer') ?>"></i></span>
                                <div>
                                    <a href="<?= url('tasks/show?id=' . (int)$t['id']) ?>" title="<?= e($t['title']) ?>"><?= e($t['title']) ?></a>
                                    <small>by <?= e($t['client']) ?></small>
                                </div>
                            </div>
                        </td>
                        <td class="dash-col-cat" title="<?= e($t['category']) ?>"><?= e($t['category']) ?></td>
                        <td class="dash-col-loc" title="<?= e($t['location']) ?>"><i class="bi bi-geo-alt"></i> <?= e($t['location']) ?></td>
                        <td class="dash-col-pay"><span class="dash-pill dash-pill-<?= $t['job_type'] === 'volunteer' ? 'volunteer' : 'paid' ?>"><?= e(job_pay_short($t)) ?></span></td>
                        <td><small><?= time_ago($t['created_at']) ?></small></td>
                        <td><a class="dash-btn dash-btn-ghost dash-btn-sm" href="<?= url('tasks/show?id=' . (int)$t['id']) ?>">View</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<div class="dash-panels-2">
    <div class="dash-panel">
        <div class="dash-panel-head">
            <h3><i class="bi bi-send"></i> My applications <?php if (!empty($applications)): ?><span class="dash-count"><?= count($applications) ?></span><?php endif; ?></h3>
            <a href="<?= url('chat') ?>">Chat</a>
        </div>
        <?php if (empty($applications)): ?>
            <div class="dash-empty"><i class="bi bi-cursor"></i>You haven't applied to any jobs yet — browse the jobs above and send your first application.</div>
        <?php else: ?>
            <ul class="dash-task-list">
                <?php foreach ($applications as $a): ?>
                    <li class="dash-task">
                        <div class="dash-task-icon ds-violet"><i class="bi bi-file-earmark-text"></i></div>
                        <div class="dash-task-body">
                            <a href="<?= url('tasks/show?id=' . (int)$a['task_id']) ?>"><strong><?= e($a['task_title']) ?></strong></a>
                            <small><i class="bi bi-geo-alt"></i> <?= e($a['location']) ?> · Bid <?= money($a['bid_amount']) ?></small>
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
                <?php foreach (array_slice($notifications, 0, 6) as $n): ?>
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
    <div class="dash-rate-row dash-rate-row-4">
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

<script>window.__dashSeries = <?= json_encode($series) ?>;</script>
