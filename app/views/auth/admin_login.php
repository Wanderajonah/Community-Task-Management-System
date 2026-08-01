<div class="auth-card">
    <h1>Admin Login</h1>
    <form method="post" action="<?= url('admin/login') ?>" class="stack-form">
        <?= csrf_field() ?>
        <input class="form-control" type="email" name="email" placeholder="Admin email" required>
        <input class="form-control" type="password" name="password" placeholder="Password" required>
        <button class="btn btn-success w-100">Sign in</button>
        <div class="d-flex justify-content-between"><a href="<?= url('login') ?>">Provider / worker login</a></div>
    </form>
</div>
