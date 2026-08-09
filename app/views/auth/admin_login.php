<div class="auth-card">
    <img src="<?= asset('images/logo.png') ?>" alt="Community Task Management System" class="auth-brand-img">
    <h1>Administrator Sign in</h1>
    <p class="auth-lede">Community Task Management System (CTMS) administration.</p>
    <form method="post" action="<?= url('admin/login') ?>" class="stack-form">
        <?= csrf_field() ?>
        <input class="form-control" type="email" name="email" placeholder="Admin email" required>
        <input class="form-control" type="password" name="password" placeholder="Password" required>
        <button class="btn btn-success w-100">Sign in</button>
        <div class="d-flex justify-content-between"><a href="<?= url('login') ?>">Worker / client login</a></div>
    </form>
</div>