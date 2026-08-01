<?php
$statusPill = static fn(string $s): string => in_array(strtolower($s), ['suspended', 'inactive', 'banned', 'rejected'], true)
    ? 'tk-pill-suspended'
    : (in_array(strtolower($s), ['active', 'verified'], true) ? 'tk-pill-active' : 'tk-pill-pending');
?>
<div class="page-head"><div><h1>Users</h1><p>Manage admins, clients and workers.</p></div></div>
<form class="filter-bar mb-3"><input class="form-control" name="q" value="<?= e(Request::input('q','')) ?>" placeholder="Search users"><select class="form-select" name="role"><option value="">All roles</option><?php foreach (['admin','client','worker'] as $r): ?><option <?= Request::input('role')===$r?'selected':'' ?>><?= e($r) ?></option><?php endforeach; ?></select><button class="btn btn-primary"><i class="bi bi-funnel me-1"></i>Filter</button></form>
<div class="panel">
    <div class="panel-head">
        <div><h3>User accounts</h3><span class="panel-sub">All registered members on Banda CTMS</span></div>
        <span class="tk-count-chip"><i class="bi bi-people"></i> <?= count($users) ?> users</span>
    </div>
    <div class="panel-body panel-body-flush table-responsive">
        <table class="table data-table">
            <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Community</th><th>Status</th><th>Rating</th><th class="text-end">Action</th></tr></thead>
            <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td>
                        <strong><?= e($u['name']) ?></strong>
                        <span class="d-block tk-task-meta">Member since <?= e(date('M j, Y', strtotime($u['created_at'] ?? 'now'))) ?></span>
                    </td>
                    <td><?= e($u['email']) ?></td>
                    <td><?= e($u['phone']) ?></td>
                    <td><span class="tk-pill tk-pill-<?= e($u['role']) ?>"><?= e($u['role']) ?></span></td>
                    <td><?= e($u['community']) ?></td>
                    <td><span class="tk-pill <?= $statusPill((string)$u['status']) ?>"><?= e($u['status']) ?></span></td>
                    <td><span class="tk-rating"><i class="bi bi-star-fill"></i> <?= number_format((float)$u['rating'],1) ?></span></td>
                    <td class="text-end">
                        <?php if ($u['role']==='worker'): ?>
                            <form method="post" action="<?= url('admin/users/verify') ?>" class="d-inline-flex align-items-center gap-1">
                                <?= csrf_field() ?>
                                <input type="hidden" name="user_id" value="<?= e($u['id']) ?>">
                                <select name="status" class="form-select form-select-sm tk-verify-select" title="Verification status">
                                    <option value="verified" <?= $u['verification_status']==='verified'?'selected':'' ?>>Verify</option>
                                    <option value="pending" <?= $u['verification_status']==='pending'?'selected':'' ?>>Pending</option>
                                    <option value="rejected" <?= $u['verification_status']==='rejected'?'selected':'' ?>>Reject</option>
                                </select>
                                <button class="tk-icon-btn" title="Save"><i class="bi bi-check-lg"></i></button>
                            </form>
                        <?php else: ?>
                            <span class="tk-task-meta">—</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
