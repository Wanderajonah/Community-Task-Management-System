<div class="dash-hero">
    <div>
        <h1>Good day, <?= e(auth()['name'] ?? 'there') ?> 👋</h1>
        <p>Find work, track applications and manage your gigs in Banda.</p>
    </div>
    <div class="dash-hero-actions">
        <a class="dash-btn dash-btn-primary" href="<?= url('tasks') ?>"><i class="bi bi-search"></i> Browse jobs</a>
        <a class="dash-btn dash-btn-ghost" href="<?= url('profile') ?>#worker"><i class="bi bi-sliders"></i> Set availability</a>
    </div>
</div>

<div class="dash-stats">
    <div class="dash-stat">
        <div class="ds-icon ds-amber"><i class="bi bi-briefcase"></i></div>
        <div class="ds-label">Jobs available</div>
        <div class="ds-value"><?= (int)($stats['available'] ?? 0) ?></div>
    </div>
    <div class="dash-stat">
        <div class="ds-icon ds-blue"><i class="bi bi-send-check"></i></div>
        <div class="ds-label">Applications sent</div>
        <div class="ds-value"><?= (int)($stats['applied'] ?? 0) ?></div>
    </div>
    <div class="dash-stat">
        <div class="ds-icon ds-violet"><i class="bi bi-person-check"></i></div>
        <div class="ds-label">Hired now</div>
        <div class="ds-value"><?= (int)($stats['hired'] ?? 0) ?></div>
    </div>
    <div class="dash-stat">
        <div class="ds-icon ds-green"><i class="bi bi-patch-check"></i></div>
        <div class="ds-label">Jobs completed</div>
        <div class="ds-value"><?= (int)($stats['completed'] ?? 0) ?></div>
    </div>
    <div class="dash-stat">
        <div class="ds-icon ds-rose"><i class="bi bi-wallet2"></i></div>
        <div class="ds-label">Total earnings</div>
        <div class="ds-value"><?= money($stats['earnings'] ?? 0) ?></div>
    </div>
</div>

<div class="dash-grid dash-grid-main">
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
        </div>
        <div class="dash-verif" style="border-top:1px solid rgba(20,40,26,.05)">
            <i class="bi bi-mortarboard"></i>
            <div class="dash-verif-body">
                <strong><?= (int)($profile['experience_years'] ?? 0) ?> years experience</strong>
                <small><?= $profile['portfolio_url'] ? 'Portfolio linked' : 'Add a portfolio to boost your profile' ?></small>
            </div>
        </div>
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
