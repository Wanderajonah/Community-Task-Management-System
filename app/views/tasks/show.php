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
            <span class="td-chip td-chip-jobtype"><i class="bi bi-<?= $task['job_type'] === 'volunteer' ? 'heart' : 'currency-exchange' ?>"></i> <?= e(job_type_label($task['job_type'])) ?></span>
        </div>
    </div>

    <div class="td-body">
        <h3 class="td-section-title"><i class="bi bi-card-text"></i> Job details</h3>
        <p class="td-description"><?= nl2br(e($task['description'])) ?></p>

        <div class="td-stats">
            <div class="td-stat"><span><i class="bi bi-cash-stack"></i> Pay</span><strong><?= e(job_pay_text($task)) ?></strong></div>
            <div class="td-stat"><span><i class="bi bi-people"></i> Applications</span><strong><?= $__appCount ?></strong></div>
            <div class="td-stat"><span><i class="bi bi-telephone"></i> Contact</span><strong><?= e($task['client_phone'] ?? '—') ?></strong></div>
        </div>

        <?php if ($task['organization']): ?>
            <div class="td-org">
                <span class="td-avatar td-avatar-org"><?= e(initials($task['organization'])) ?></span>
                <div>
                    <div class="td-org-name"><?= e($task['organization']) ?></div>
                    <div class="td-org-sub">
                        <?= $task['organization_sector'] ? e($task['organization_sector']) . ' &middot; ' : '' ?><?= e($task['organization_location']) ?>
                        <?php if ($task['organization_contact']): ?>&middot; <?= e($task['organization_contact']) ?> (<?= e($task['organization_phone']) ?>)<?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($task['qualifications'] || $task['required_skills'] || $task['min_age'] || $task['max_age']): ?>
            <div class="row g-3 td-requirements">
                <?php if ($task['qualifications']): ?>
                    <div class="col-md-4">
                        <h4><i class="bi bi-mortarboard"></i> Qualifications</h4>
                        <p><?= nl2br(e($task['qualifications'])) ?></p>
                    </div>
                <?php endif; ?>
                <?php if ($task['required_skills']): ?>
                    <div class="col-md-4">
                        <h4><i class="bi bi-list-check"></i> Required skills</h4>
                        <p><?= nl2br(e($task['required_skills'])) ?></p>
                    </div>
                <?php endif; ?>
                <div class="col-md-4">
                    <h4><i class="bi bi-person-hearts"></i> Age bracket</h4>
                    <p><?= $task['min_age'] || $task['max_age'] ? (($task['min_age'] ?: '—') . ' – ' . ($task['max_age'] ?: '—')) . ' years' : 'No age restriction' ?></p>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($__editable): ?>
            <div class="td-actions">
                <a class="btn btn-outline-primary btn-sm" href="<?= url('tasks/edit?id=' . (int)$task['id']) ?>"><i class="bi bi-pencil"></i> Edit task</a>
            </div>
        <?php endif; ?>

        <?php if ($__canApply): ?>
            <form class="td-form" method="post" action="<?= url('tasks/apply') ?>" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="task_id" value="<?= e($task['id']) ?>">
                <h3><i class="bi bi-send"></i> Apply for this job</h3>
                <div>
                    <label class="form-label">Your bid (UGX)</label>
                    <input class="form-control" type="number" name="bid_amount" value="<?= e($task['budget']) ?>" required>
                </div>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <label class="form-label">CV / Resume (PDF, DOC)</label>
                        <input class="form-control" type="file" name="cv_file" accept=".pdf,.doc,.docx">
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label">Application letter (PDF, DOC)</label>
                        <input class="form-control" type="file" name="letter_file" accept=".pdf,.doc,.docx">
                    </div>
                </div>
                <div>
                    <label class="form-label">Cover message</label>
                    <textarea class="form-control" name="message" rows="4" placeholder="Explain your experience, qualifications and availability" required></textarea>
                </div>
                <button class="btn btn-success"><i class="bi bi-check2-circle"></i> Submit Application</button>
            </form>
        <?php endif; ?>

        <?php if (auth()['role'] === 'worker' && auth()['id'] !== (int)$task['client_id']): ?>
            <form class="td-form td-form-chat" method="post" action="<?= url('chat/start') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="task_id" value="<?= e($task['id']) ?>">
                <input type="hidden" name="worker_id" value="<?= e(auth()['id']) ?>">
                <h3><i class="bi bi-chat-dots"></i> Talk to the job poster</h3>
                <p class="td-form-hint">Ask questions or negotiate before applying.</p>
                <button class="btn btn-outline-primary"><i class="bi bi-chat-dots"></i> Message <?= e(explode(' ', trim($task['client']))[0]) ?></button>
            </form>
        <?php endif; ?>

        <h3 class="td-section-title td-applicants-title"><i class="bi bi-people"></i> Applicants <span class="td-count"><?= $__appCount ?></span></h3>
        <?php if ($applications): ?>
            <?php foreach ($applications as $a): ?>
                <div class="td-applicant">
                    <span class="td-avatar"><?= e(initials($a['worker'])) ?></span>
                    <div class="td-applicant-body">
                        <div class="td-applicant-head">
                            <strong><?= e($a['worker']) ?></strong>
                            <span class="td-applicant-head-right">
                                <span class="td-app-status <?= e($a['status'] ?? 'pending') ?>"><?= e($a['status'] ?? 'pending') ?></span>
                                <span class="td-bid"><?= money($a['bid_amount']) ?></span>
                            </span>
                        </div>
                        <div class="td-applicant-sub">
                            <?= e(ucfirst($a['verification_status'] ?? 'pending')) ?> &middot; ★ <?= number_format((float)$a['rating'], 1) ?>
                        </div>
                        <p><?= e($a['message']) ?></p>
                        <?php if ($a['cv_path'] || $a['letter_path']): ?>
                            <div class="td-applicant-docs">
                                <?php if ($a['cv_path']): ?><a class="btn btn-sm btn-outline-secondary" href="<?= e(upload_url($a['cv_path'])) ?>" target="_blank"><i class="bi bi-file-earmark-pdf"></i> CV</a><?php endif; ?>
                                <?php if ($a['letter_path']): ?><a class="btn btn-sm btn-outline-secondary" href="<?= e(upload_url($a['letter_path'])) ?>" target="_blank"><i class="bi bi-envelope-paper"></i> Application letter</a><?php endif; ?>
                            </div>
                        <?php endif; ?>
                        <?php if ($a['response']): ?>
                            <div class="td-manager-response">
                                <strong><i class="bi bi-chat-left-quote"></i> Response:</strong> <?= nl2br(e($a['response'])) ?>
                                <small><?= e($a['response_at'] ? 'on ' . date('M j, Y', strtotime($a['response_at'])) : '') ?></small>
                            </div>
                        <?php endif; ?>
                        <?php if ($__clientView): ?>
                            <div class="d-flex gap-2 flex-wrap align-items-start">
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
                                <form method="post" action="<?= url('applications/respond') ?>" class="td-respond-form">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="task_id" value="<?= e($task['id']) ?>">
                                    <input type="hidden" name="application_id" value="<?= e($a['id']) ?>">
                                    <input class="form-control form-control-sm" name="response" placeholder="Reply to this applicant&hellip;" required>
                                    <button class="btn btn-sm btn-outline-primary"><i class="bi bi-send"></i> Respond</button>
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

        <?php if ($payment && $task['assigned_worker_id']): ?>
                <div class="td-escrow td-escrow-<?= e($payment['status']) ?>">
                <div class="td-escrow-head">
                    <span class="td-escrow-icon"><i class="bi <?= $payment['status'] === 'pending' ? 'bi-shield-lock' : 'bi-unlock' ?>"></i></span>
                    <div class="td-escrow-title">
                        <strong><?= $payment['status'] === 'pending' ? 'Escrow funded' : 'Escrow released' ?></strong>
                        <small><?= $payment['status'] === 'pending' ? 'UGX ' . number_format((float)$payment['amount']) . ' is held safely. It releases automatically once both you and the ' . ($__clientView ? 'worker' : 'client') . ' confirm the job is complete.' : 'Released to the worker · now awaiting payout.' ?></small>
                    </div>
                    <span class="td-escrow-amount"><?= money($payment['amount']) ?></span>
                </div>
                <div class="td-escrow-row">
                    <span>Amount</span><strong><?= money($payment['amount']) ?></strong>
                    <span>Platform fee (<?= e(config('app.commission_label')) ?>)</span><strong><?= money($payment['platform_fee']) ?></strong>
                    <span>Worker receives</span><strong><?= money((float)$payment['amount'] - (float)$payment['platform_fee']) ?></strong>
                    <span>Method</span><strong><?= e(str_replace('_', ' ', $payment['method'])) ?></strong>
                </div>
                <?php if ($payment['status'] === 'pending'): ?>
                    <div class="td-escrow-track">
                        <div class="<?= $task['worker_completed_at'] ? 'done' : '' ?>"><i class="bi <?= $task['worker_completed_at'] ? 'bi-check-circle-fill' : 'bi-circle' ?>"></i> Worker marked the job complete</div>
                        <div class="<?= $task['client_completed_at'] ? 'done' : '' ?>"><i class="bi <?= $task['client_completed_at'] ? 'bi-check-circle-fill' : 'bi-circle' ?>"></i> Client confirmed the work is done</div>
                        <div class="td-escrow-track-note"><i class="bi bi-arrow-repeat"></i> Escrow releases automatically when both confirm</div>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if ($task['assigned_worker_id'] && $__clientView): ?>
            <?php if (!$payment): ?>
                <form class="td-form" method="post" action="<?= url('payments') ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="task_id" value="<?= e($task['id']) ?>">
                    <h3><i class="bi bi-shield-lock"></i> Fund escrow <span class="td-chip td-chip-jobtype"><i class="bi bi-percent"></i> <?= e(config('app.commission_label')) ?> commission</span></h3>
                    <p class="td-form-hint">Pay the agreed amount into escrow. The money is held safely and released automatically once both you and the worker confirm the job is complete.</p>
                    <?php if ($walletAvailable !== null && $walletAvailable < (float)$task['budget']): ?>
                        <p class="td-form-hint text-danger"><i class="bi bi-exclamation-triangle"></i> Your wallet balance is <?= money($walletAvailable) ?>. Top up in <a href="<?= url('wallet') ?>">My Wallet</a> to cover the <?= money($task['budget']) ?> escrow.</p>
                    <?php endif; ?>
                    <div class="row g-3">
                        <div class="col-sm-4">
                            <label class="form-label">Amount (UGX)</label>
                            <input class="form-control" type="number" name="amount" value="<?= e($task['budget']) ?>" min="1" required>
                        </div>
                        <div class="col-sm-4">
                            <label class="form-label">Method</label>
                            <select class="form-select" name="method">
                                <option value="mobile_money">Mobile Money</option>
                                <option value="cash">Cash</option>
                                <option value="bank">Bank</option>
                            </select>
                        </div>
                        <div class="col-sm-4">
                            <label class="form-label">Reference</label>
                            <input class="form-control" name="provider_reference" placeholder="Receipt or mobile money reference">
                        </div>
                    </div>
                    <button class="btn btn-success"><i class="bi bi-shield-check"></i> Fund escrow</button>
                </form>
            <?php elseif ($payment['status'] === 'pending'): ?>
                <?php if ($task['client_completed_at']): ?>
                    <div class="td-note td-note-waiting">
                        <i class="bi bi-hourglass-split"></i>
                        <div><strong>You have confirmed the work is done.</strong><br>Waiting for the worker to mark the job complete — the escrow releases automatically once both of you confirm.</div>
                    </div>
                <?php else: ?>
                    <form class="td-form" method="post" action="<?= url('tasks/complete') ?>">
                        <?= csrf_field() ?>
                        <input type="hidden" name="task_id" value="<?= e($task['id']) ?>">
                        <h3><i class="bi bi-unlock"></i> Confirm job complete</h3>
                        <p class="td-form-hint">Confirm you are satisfied with the work. The escrow of <?= money($payment['amount']) ?> (<?= money($payment['platform_fee']) ?> <?= e(config('app.commission_label')) ?> commission) releases automatically once the worker also confirms completion.</p>
                        <button class="btn btn-success"><i class="bi bi-check2-circle"></i> Confirm work done</button>
                    </form>
                <?php endif; ?>
            <?php endif; ?>
        <?php endif; ?>

        <?php if ($payment && $payment['status'] === 'pending' && (int)$task['assigned_worker_id'] === (int)auth()['id']): ?>
            <?php if ($task['worker_completed_at']): ?>
                <div class="td-note td-note-waiting">
                    <i class="bi bi-hourglass-split"></i>
                    <div><strong>You have marked this job complete.</strong><br>Waiting for the client to confirm — the escrow releases automatically once both of you confirm.</div>
                </div>
            <?php else: ?>
                <form class="td-form" method="post" action="<?= url('tasks/complete') ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="task_id" value="<?= e($task['id']) ?>">
                    <h3><i class="bi bi-flag"></i> Mark job complete</h3>
                    <p class="td-form-hint">Done with the work? Mark it complete. The escrow releases automatically once the client also confirms.</p>
                    <button class="btn btn-success"><i class="bi bi-check2-circle"></i> I have completed the job</button>
                </form>
            <?php endif; ?>
        <?php endif; ?>

        <?php if ($__clientView && (int)$task['assigned_worker_id'] > 0 && (!$payment || $payment['status'] === 'completed')): ?>
            <form class="td-form" method="post" action="<?= url('ratings') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="task_id" value="<?= e($task['id']) ?>">
                <input type="hidden" name="reviewee_id" value="<?= e($task['assigned_worker_id']) ?>">
                <h3><i class="bi bi-star"></i> Rate the worker</h3>
                <div class="row g-3">
                    <div class="col-sm-4">
                        <label class="form-label">Rating</label>
                        <select class="form-select" name="rating"><?php for ($i = 5; $i >= 1; $i--): ?><option value="<?= $i ?>"><?= $i ?> stars</option><?php endfor; ?></select>
                    </div>
                    <div class="col-sm-8">
                        <label class="form-label">Review</label>
                        <textarea class="form-control" name="review" rows="2" placeholder="Review the completed work"></textarea>
                    </div>
                </div>
                <button class="btn btn-success"><i class="bi bi-check2-circle"></i> Save Rating</button>
            </form>
        <?php endif; ?>
    </div>
</div>