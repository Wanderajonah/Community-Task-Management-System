<div class="dash-hero">
    <div>
        <h1>My Wallet</h1>
        <p>Escrow, earnings and payout history</p>
    </div>
    <div class="dash-hero-actions">
        <a class="dash-btn dash-btn-ghost" href="<?= url('tasks') ?>"><i class="bi bi-search"></i> Browse jobs</a>
        <a class="dash-btn dash-btn-primary" href="<?= url('profile') ?>#worker"><i class="bi bi-patch-check"></i> Set availability</a>
    </div>
</div>

<div class="dash-stats">
    <div class="dash-stat">
        <div class="ds-body">
            <span class="ds-icon ds-green"><i class="bi bi-cash-stack"></i></span>
            <div class="ds-title">Available</div>
            <div class="ds-value"><?= money($summary['available']) ?></div>
        </div>
        <div class="ds-foot"><span class="ds-vs">Released, awaiting payout</span></div>
    </div>
    <div class="dash-stat">
        <div class="ds-body">
            <span class="ds-icon ds-amber"><i class="bi bi-shield-lock"></i></span>
            <div class="ds-title">In escrow</div>
            <div class="ds-value"><?= money($summary['escrow']) ?></div>
        </div>
        <div class="ds-foot"><span class="ds-vs">Held until the client releases</span></div>
    </div>
    <div class="dash-stat">
        <div class="ds-body">
            <span class="ds-icon ds-blue"><i class="bi bi-wallet2"></i></span>
            <div class="ds-title">Paid out</div>
            <div class="ds-value"><?= money($summary['paid_out']) ?></div>
        </div>
        <div class="ds-foot"><span class="ds-vs">Paid to you so far</span></div>
    </div>
    <div class="dash-stat">
        <div class="ds-body">
            <span class="ds-icon ds-rose"><i class="bi bi-graph-up-arrow"></i></span>
            <div class="ds-title">Total earned</div>
            <div class="ds-value"><?= money($summary['total']) ?></div>
        </div>
        <div class="ds-foot"><span class="ds-vs">Lifetime released earnings</span></div>
    </div>
</div>

<div class="dash-panel">
    <div class="dash-panel-head">
        <h3><i class="bi bi-clock-history"></i> Payment history</h3>
        <span class="dash-panel-sub">Every funded job, with its escrow and payout status</span>
    </div>
    <?php if (empty($payments)): ?>
        <div class="dash-empty"><i class="bi bi-wallet2"></i>No payments yet — apply to jobs and get hired to start earning.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table dash-table align-middle">
                <thead>
                    <tr><th>Job</th><th>Client</th><th>Amount</th><th>Commission</th><th>Status</th><th>Date</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($payments as $p): ?>
                        <?php $pill = $p['paid_out_at'] ? 'paid' : ($p['status'] === 'completed' ? 'accepted' : 'pending'); ?>
                        <?php $label = $p['paid_out_at'] ? 'Paid out' : ($p['status'] === 'completed' ? 'Released' : 'In escrow'); ?>
                        <tr>
                            <td class="dash-task-name"><a href="<?= url('tasks/show?id=' . (int)$p['task_id']) ?>"><?= e($p['task_title']) ?></a></td>
                            <td><?= e($p['client']) ?></td>
                            <td class="dash-budget"><?= money($p['amount']) ?></td>
                            <td><?= money($p['platform_fee']) ?></td>
                            <td><span class="dash-pill dash-pill-<?= e($pill) ?>"><?= e($label) ?></span></td>
                            <td><small><?= e(date('M j, Y', strtotime($p['created_at']))) ?></small></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
