<?php $__escValue = (float)$stats['escrow']; ?>
<div class="page-head"><div><h1>Payouts</h1><p>Release escrow funds to workers once jobs are completed and reviewed.</p></div></div>

<div class="row g-3 mb-4">
    <div class="col-xl-4 col-md-6">
        <div class="card stat-card h-100">
            <div class="stat-top">
                <span class="icon-chip icon-chip-warning"><i class="bi bi-shield-lock"></i></span>
            </div>
            <div class="stat-value" title="<?= e(money($__escValue)) ?>"><?= e($__escValue >= 1000000 ? number_format($__escValue / 1000000, 1) . 'M' : number_format($__escValue)) ?></div>
            <div class="stat-title">Escrow held</div>
            <div class="stat-sub">Funds in escrow across open jobs</div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6">
        <div class="card stat-card h-100">
            <div class="stat-top">
                <span class="icon-chip icon-chip-primary"><i class="bi bi-cash-stack"></i></span>
            </div>
            <div class="stat-value"><?= number_format((int)$stats['payouts_pending']) ?></div>
            <div class="stat-title">Awaiting payout</div>
            <div class="stat-sub">Released earnings not yet paid out</div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6">
        <div class="card stat-card stat-accent-gold h-100">
            <div class="stat-top">
                <span class="icon-chip icon-chip-success"><i class="bi bi-patch-check"></i></span>
            </div>
            <div class="stat-value"><?= number_format((int)$stats['payouts_paid']) ?></div>
            <div class="stat-title">Payouts completed</div>
            <div class="stat-sub">Total worker payouts processed</div>
        </div>
    </div>
</div>

<div class="panel mb-4">
    <div class="panel-head">
        <div><h3><i class="bi bi-hourglass-split"></i> Payout queue</h3><span class="panel-sub">Payments released by clients, waiting for you to pay the worker</span></div>
        <span class="panel-legend"><i class="bi bi-cash-coin"></i> <?= count($queue) ?> pending</span>
    </div>
    <div class="panel-body-flush">
        <?php if (!$queue): ?>
            <div class="p-5 text-center text-muted"><i class="bi bi-check2-circle d-block fs-3 mb-2 text-success"></i>All released payments have been paid out.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover data-table dt-no-search align-middle">
                    <thead><tr><th>Job</th><th>Worker</th><th>Client</th><th>Amount</th><th>Commission</th><th>Worker receives</th><th>Released</th><th></th></tr></thead>
                    <tbody>
                    <?php foreach ($queue as $p): ?>
                        <tr>
                            <td><a href="<?= url('tasks/show?id=' . (int)$p['task_id']) ?>"><strong><?= e($p['task_title']) ?></strong></a></td>
                            <td><strong><?= e($p['worker']) ?></strong></td>
                            <td><?= e($p['client']) ?></td>
                            <td><span class="badge text-bg-success"><?= money($p['amount']) ?></span></td>
                            <td><span class="text-muted"><?= money($p['platform_fee']) ?></span></td>
                            <td><strong><?= money((float)$p['amount'] - (float)$p['platform_fee']) ?></strong></td>
                            <td><small><?= e(date('M j, Y', strtotime($p['paid_at']))) ?></small></td>
                            <td class="text-end">
                                <form method="post" action="<?= url('admin/payouts/mark') ?>">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="payment_id" value="<?= e($p['id']) ?>">
                                    <button class="btn btn-sm btn-success" title="Mark this payout as paid"><i class="bi bi-check2-circle"></i> Mark paid</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="panel">
    <div class="panel-head">
        <div><h3><i class="bi bi-clock-history"></i> Recently paid out</h3><span class="panel-sub">Latest worker payouts processed on the platform</span></div>
    </div>
    <div class="panel-body-flush">
        <?php if (!$paid): ?>
            <div class="p-5 text-center text-muted">No payouts processed yet.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover data-table dt-no-search align-middle">
                    <thead><tr><th>Job</th><th>Worker</th><th>Amount</th><th>Commission</th><th>Paid out</th></tr></thead>
                    <tbody>
                    <?php foreach ($paid as $p): ?>
                        <tr>
                            <td><a href="<?= url('tasks/show?id=' . (int)$p['task_id']) ?>"><strong><?= e($p['task_title']) ?></strong></a></td>
                            <td><strong><?= e($p['worker']) ?></strong></td>
                            <td><span class="badge text-bg-success"><?= money($p['amount']) ?></span></td>
                            <td><span class="text-muted"><?= money($p['platform_fee']) ?></span></td>
                            <td><small><?= e(date('M j, Y', strtotime($p['paid_out_at']))) ?></small></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
