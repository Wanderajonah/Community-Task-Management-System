<div class="page-head"><div><h1>Add User</h1><p>Create a worker or client account on behalf of a community member.</p></div><a class="btn btn-light" href="<?= url('admin/users') ?>"><i class="bi bi-arrow-left me-1"></i> Back to Users</a></div>
<div class="panel">
    <div class="panel-head">
        <div><h3>New account</h3><span class="panel-sub">The member will sign in with these credentials.</span></div>
    </div>
    <div class="panel-body">
        <form method="post" action="<?= url('admin/users/store') ?>" class="stack-form">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label mb-1">Full name</label>
                    <input class="form-control" name="name" placeholder="e.g. Aisha Nakato" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label mb-1">Email address</label>
                    <input class="form-control" type="email" name="email" placeholder="name@example.com" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label mb-1">Phone</label>
                    <input class="form-control" name="phone" placeholder="+256 700 000 000" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label mb-1">Password</label>
                    <input class="form-control" type="text" name="password" placeholder="Temporary password" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label mb-1">Role</label>
                    <select class="form-select" name="role" required>
                        <option value="worker" selected>Worker (job seeker)</option>
                        <option value="client">Client (job poster)</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label mb-1">Community</label>
                    <select class="form-select" name="community_id">
                        <option value="">None / General</option>
                        <?php foreach ($communities as $c): ?><option value="<?= e($c['id']) ?>"><?= e($c['name']) ?></option><?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="d-flex gap-2 mt-2">
                <button class="btn btn-success"><i class="bi bi-check-lg me-1"></i> Create account</button>
                <a class="btn btn-light" href="<?= url('admin/users') ?>">Cancel</a>
            </div>
        </form>
    </div>
</div>
