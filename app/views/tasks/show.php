<?php
$__appCount = count($applications);
$__editable = auth()['id'] === (int)$task['client_id'] || has_role(['admin']);
$__canApply = auth()['role'] === 'worker' && $task['status'] === 'open';
$__clientView = auth()['id'] === (int)$task['client_id'];
?>
<div class="td-backbar">
    <a class="btn btn-light btn-sm" href="<?= url('tasks') ?>"><i class="bi bi-arrow-left"></i> All Jobs</a>
</div>

<div class="task-dialog" id="taskDialog">
    <div class="td-hero">
        <div class="td-hero-top">
            <span class="td-chip"><i class="bi <?= e($task['icon'] ?? 'bi-briefcase') ?>"></i> <?= e($task['category']) ?></span>
            <span class="td-status td-status-<?= e($task['status']) ?>"><?= e(str_replace('_', ' ', $task['status'])) ?></span>
        </div>
        <h1 class="td-title"><?= e($task['title']) ?></h1>
        <div class="td-meta">
            <span><i class="bi bi-geo-alt"></i> <?= e($task['location']) ?><?= $task['community'] ? ' &middot; ' . e($task['community']) : '' ?></span>
            <span><i class="bi bi-calendar-event"></i> Due <?= e(date('M j, Y', strtotime($task['due_at']))) ?></span>
            <span><i class="bi bi-person-badge"></i> <?= e($task['client']) ?></span>
        </div>
    </div>

    <div class="td-body">
        <h3 class="td-section-title">Task details</h3>
        <p class="td-description"><?= nl2br(e($task['description'])) ?></p>

        <div class="td-stats">
            <div class="td-stat"><span>Budget</span><strong><?= money($task['budget']) ?></strong></div>
            <div class="td-stat"><span>Applications</span><strong><?= $__appCount ?></strong></div>
            <div class="td-stat"><span>Contact</span><strong><?= e($task['client_phone'] ?? '—') ?></strong></div>
        </div>

        <?php if ($__editable): ?>
            <div class="td-actions">
                <a class="btn btn-outline-primary btn-sm" href="<?= url('tasks/edit?id=' . (int)$task['id']) ?>"><i class="bi bi-pencil"></i> Edit task</a>
            </div>
        <?php endif; ?>

        <?php if ($__canApply): ?>
            <form class="td-form" method="post" action="<?= url('tasks/apply') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="task_id" value="<?= e($task['id']) ?>">
                <h3>Apply for this job</h3>
                <input class="form-control" type="number" name="bid_amount" value="<?= e($task['budget']) ?>" required>
                <textarea class="form-control" name="message" rows="4" placeholder="Explain your experience and availability" required></textarea>
                <button class="btn btn-success">Submit Application</button>
            </form>
        <?php endif; ?>

        <h3 class="td-section-title td-applicants-title">Applicants <span class="td-count"><?= $__appCount ?></span></h3>
        <?php if ($applications): ?>
            <?php foreach ($applications as $a): ?>
                <div class="td-applicant">
                    <span class="td-avatar"><?= e(initials($a['worker'])) ?></span>
                    <div class="td-applicant-body">
                        <div class="td-applicant-head">
                            <strong><?= e($a['worker']) ?></strong>
                            <span class="td-bid"><?= money($a['bid_amount']) ?></span>
                        </div>
                        <div class="td-applicant-sub">
                            <?= e(ucfirst($a['verification_status'] ?? 'pending')) ?> &middot; ★ <?= number_format((float)$a['rating'], 1) ?>
                        </div>
                        <p><?= e($a['message']) ?></p>
                        <?php if ($__clientView): ?>
                            <div class="d-flex gap-2 flex-wrap">
                                <form method="post" action="<?= url('applications/action') ?>">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="task_id" value="<?= e($task['id']) ?>">
                                    <input type="hidden" name="application_id" value="<?= e($a['id']) ?>">
                                    <input type="hidden" name="status" value="accepted">
                                    <button class="btn btn-sm btn-success"><i class="bi bi-check-lg"></i> Hire</button>
                                </form>
                                <form method="post" action="<?= url('applications/action') ?>">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="task_id" value="<?= e($task['id']) ?>">
                                    <input type="hidden" name="application_id" value="<?= e($a['id']) ?>">
                                    <input type="hidden" name="status" value="rejected">
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-x-lg"></i> Reject</button>
                                </form>
                                <form method="post" action="<?= url('chat/start') ?>">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="task_id" value="<?= e($task['id']) ?>">
                                    <input type="hidden" name="worker_id" value="<?= e($a['worker_id']) ?>">
                                    <button class="btn btn-sm btn-outline-primary"><i class="bi bi-chat-dots"></i> Chat</button>
                                </form>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p class="td-empty"><i class="bi bi-inbox"></i> No applications yet.</p>
        <?php endif; ?>

        <?php if ($task['assigned_worker_id'] && $__clientView): ?>
            <form class="td-form" method="post" action="<?= url('payments') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="task_id" value="<?= e($task['id']) ?>">
                <input type="hidden" name="payee_id" value="<?= e($task['assigned_worker_id']) ?>">
                <h3>Record payment</h3>
                <input class="form-control" type="number" name="amount" value="<?= e($task['budget']) ?>" required>
                <select class="form-select" name="method">
                    <option value="mobile_money">Mobile Money</option>
                    <option value="cash">Cash</option>
                    <option value="bank">Bank</option>
                </select>
                <input class="form-control" name="provider_reference" placeholder="Receipt or mobile money reference">
                <button class="btn btn-outline-success">Save Payment</button>
            </form>

            <form class="td-form" method="post" action="<?= url('ratings') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="task_id" value="<?= e($task['id']) ?>">
                <input type="hidden" name="reviewee_id" value="<?= e($task['assigned_worker_id']) ?>">
                <h3>Complete &amp; rate</h3>
                <select class="form-select" name="rating"><?php for ($i = 5; $i >= 1; $i--): ?><option value="<?= $i ?>"><?= $i ?> stars</option><?php endfor; ?></select>
                <textarea class="form-control" name="review" rows="3" placeholder="Review the completed work"></textarea>
                <button class="btn btn-success">Save Rating</button>
            </form>
        <?php endif; ?>
    </div>
</div>
