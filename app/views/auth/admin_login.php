<div class="auth-card">
    <img src="<?= asset('images/logo.png') ?>" alt="Community Task Management System" class="auth-brand-img">
    <h1>Administrator Sign in</h1>
    <form method="post" action="<?= url('admin/login') ?>" class="stack-form">
        <?= csrf_field() ?>
        <input class="form-control" type="email" name="email" placeholder="Admin email" required>
        <div class="password-field"><input class="form-control" type="password" name="password" placeholder="Password" required autocomplete="current-password"><button type="button" class="password-toggle" aria-label="Show password"><i class="bi bi-eye"></i></button></div>
        <button class="btn btn-success w-100">Sign in</button>
        <div class="d-flex justify-content-between"><a href="<?= url('login') ?>">Worker / client login</a></div>
    </form>
</div>