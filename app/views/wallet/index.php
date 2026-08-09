<?php $__role = auth()['role'] ?? 'client'; ?>
<div class="dash-hero">
    <div>
        <h1>My Wallet</h1>
        <p><?= $__role === 'worker' ? 'Escrow, earnings and payout history' : 'Deposit, escrow and payment activity' ?></p>
    </div>
    <div class="dash-hero-actions">
        <?php if ($__role === 'worker'): ?>
            <a class="dash-btn dash-btn-ghost" href="<?= url('tasks') ?>"><i class="bi bi-search"></i> Browse jobs</a>
            <button class="dash-btn dash-btn-primary" data-bs-toggle="modal" data-bs-target="#withdrawModal"<?= ($summary['available'] ?? 0) <= 0 ? ' disabled' : '' ?>><i class="bi bi-cash-coin"></i> Withdraw earnings</button>
        <?php else: ?>
            <button class="dash-btn dash-btn-primary" data-bs-toggle="modal" data-bs-target="#depositModal"><i class="bi bi-wallet-fill"></i> Deposit money</button>
            <a class="dash-btn dash-btn-ghost" href="<?= url('tasks') ?>"><i class="bi bi-list-task"></i> My tasks</a>
        <?php endif; ?>
    </div>
</div>

<?php if ($__role === 'worker'): ?>
<div class="dash-stats">
    <div class="dash-stat">
        <div class="ds-body">
            <span class="ds-icon ds-green"><i class="bi bi-cash-stack"></i></span>
            <div class="ds-title">Available</div>
            <div class="ds-value"><?= money($summary['available']) ?></div>
        </div>
        <div class="ds-foot"><span class="ds-vs">Released, ready to withdraw</span></div>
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
<?php else: ?>
<div class="dash-stats">
    <div class="dash-stat">
        <div class="ds-body">
            <span class="ds-icon ds-green"><i class="bi bi-wallet-fill"></i></span>
            <div class="ds-title">Available to fund</div>
            <div class="ds-value"><?= money($summary['available']) ?></div>
        </div>
        <div class="ds-foot"><span class="ds-vs">Balance you can spend on escrow</span></div>
    </div>
    <div class="dash-stat">
        <div class="ds-body">
            <span class="ds-icon ds-blue"><i class="bi bi-cash-stack"></i></span>
            <div class="ds-title">Deposited</div>
            <div class="ds-value"><?= money($summary['deposited']) ?></div>
        </div>
        <div class="ds-foot"><span class="ds-vs">Money added to your wallet</span></div>
    </div>
    <div class="dash-stat">
        <div class="ds-body">
            <span class="ds-icon ds-amber"><i class="bi bi-shield-lock"></i></span>
            <div class="ds-title">In escrow</div>
            <div class="ds-value"><?= money($summary['escrow']) ?></div>
        </div>
        <div class="ds-foot"><span class="ds-vs">Held until you release the job</span></div>
    </div>
    <div class="dash-stat">
        <div class="ds-body">
            <span class="ds-icon ds-rose"><i class="bi bi-send-check"></i></span>
            <div class="ds-title">Released</div>
            <div class="ds-value"><?= money($summary['released']) ?></div>
        </div>
        <div class="ds-foot"><span class="ds-vs">Paid out to workers</span></div>
    </div>
</div>
<?php endif; ?>

<?php if ($__role === 'worker'): ?>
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

<div class="dash-panel">
    <div class="dash-panel-head">
        <h3><i class="bi bi-cash-coin"></i> Withdrawal history</h3>
        <span class="dash-panel-sub">Money paid out to your mobile money / bank account</span>
    </div>
    <?php if (empty($withdrawals)): ?>
        <div class="dash-empty"><i class="bi bi-cash-coin"></i>No withdrawals yet — your released earnings are withdrawn from here.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table dash-table align-middle">
                <thead>
                    <tr><th>Amount</th><th>Method</th><th>Account</th><th>Date</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($withdrawals as $w): ?>
                        <tr>
                            <td class="dash-budget"><?= money($w['amount']) ?></td>
                            <td><?= e(str_replace('_', ' ', $w['method'])) ?></td>
                            <td><?= e($w['account']) ?></td>
                            <td><small><?= e(date('M j, Y', strtotime($w['created_at']))) ?></small></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php else: ?>
<div class="dash-panel">
    <div class="dash-panel-head">
        <h3><i class="bi bi-arrow-down-circle"></i> Deposits</h3>
        <span class="dash-panel-sub">Money you have added to your wallet</span>
    </div>
    <?php if (empty($deposits)): ?>
        <div class="dash-empty"><i class="bi bi-wallet-fill"></i>No deposits yet — top up your wallet to fund jobs into escrow.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table dash-table align-middle">
                <thead>
                    <tr><th>Amount</th><th>Method</th><th>Reference</th><th>Date</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($deposits as $d): ?>
                        <tr>
                            <td class="dash-budget"><?= money($d['amount']) ?></td>
                            <td><?= e(str_replace('_', ' ', $d['method'])) ?></td>
                            <td><?= e($d['provider_reference'] ?: '—') ?></td>
                            <td><small><?= e(date('M j, Y', strtotime($d['created_at']))) ?></small></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<div class="dash-panel">
    <div class="dash-panel-head">
        <h3><i class="bi bi-clock-history"></i> Escrow activity</h3>
        <span class="dash-panel-sub">Jobs you funded and released to workers</span>
    </div>
    <?php if (empty($payments)): ?>
        <div class="dash-empty"><i class="bi bi-shield-lock"></i>No escrow activity yet — hire a worker and fund the job to get started.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table dash-table align-middle">
                <thead>
                    <tr><th>Job</th><th>Worker</th><th>Amount</th><th>Commission</th><th>Status</th><th>Date</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($payments as $p): ?>
                        <?php $pill = $p['status'] === 'pending' ? 'pending' : ($p['paid_out_at'] ? 'paid' : 'accepted'); ?>
                        <?php $label = $p['status'] === 'pending' ? 'In escrow' : ($p['paid_out_at'] ? 'Paid out' : 'Released'); ?>
                        <tr>
                            <td class="dash-task-name"><a href="<?= url('tasks/show?id=' . (int)$p['task_id']) ?>"><?= e($p['task_title']) ?></a></td>
                            <td><?= e($p['worker']) ?></td>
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
<?php endif; ?>

<?php if ($__role === 'worker'): ?>
<div class="modal fade" id="withdrawModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="post" action="<?= url('wallet/withdraw') ?>">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-cash-coin"></i> Withdraw earnings</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted small mb-3">Your full available balance is paid out. Released earnings currently awaiting payout: <strong><?= money($summary['available']) ?></strong>.</p>
                    <label class="form-label">Amount (UGX)</label>
                    <input class="form-control" type="number" value="<?= (int)$summary['available'] ?>" readonly>
                    <div class="row g-3 mt-1">
                        <div class="col-sm-6">
                            <label class="form-label">Method</label>
                            <select class="form-select" name="method">
                                <option value="mobile_money">Mobile Money</option>
                                <option value="bank">Bank</option>
                                <option value="cash">Cash</option>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Mobile / account</label>
                            <input class="form-control" name="account" placeholder="e.g. 0700123456" required>
                        </div>
                    </div>
                    <label class="form-label mt-3">Reference (optional)</label>
                    <input class="form-control" name="provider_reference" placeholder="Transaction reference">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-success"><i class="bi bi-check2-circle"></i> Withdraw <?= money($summary['available']) ?></button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php else: ?>
<div class="modal fade" id="depositModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form method="post" action="<?= url('wallet/deposit') ?>">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-wallet-fill"></i> Deposit money</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted small mb-3">Top up your wallet so you can fund jobs into escrow. Deposits are simulated for this prototype.</p>
                    <label class="form-label">Amount (UGX)</label>
                    <input class="form-control" type="number" name="amount" min="1" step="1" placeholder="e.g. 500000" required>
                    <div class="row g-3 mt-1">
                        <div class="col-sm-6">
                            <label class="form-label">Method</label>
                            <select class="form-select" name="method">
                                <option value="mobile_money">Mobile Money</option>
                                <option value="bank">Bank</option>
                                <option value="cash">Cash</option>
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Reference (optional)</label>
                            <input class="form-control" name="provider_reference" placeholder="Receipt / transaction id">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-success"><i class="bi bi-check2-circle"></i> Deposit</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>
