<div class="auth-card">
    <h1>Login</h1>
    <form method="post" action="<?= url('login') ?>" class="stack-form">
        <?= csrf_field() ?>
        <input class="form-control" type="email" name="email" placeholder="Email address" required>
        <input class="form-control" type="password" name="password" placeholder="Password" required>
        <button class="btn btn-success w-100">Login</button>
        <div class="d-flex justify-content-between"><a href="<?= url('register') ?>">Create account</a><a href="<?= url('admin/login') ?>">Admin sign in</a></div>
        <div class="text-center mt-2"><a href="<?= url('forgot-password') ?>">Forgot password?</a></div>
    </form>
</div>
