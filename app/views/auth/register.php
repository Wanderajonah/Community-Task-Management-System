<div class="auth-card wide">
    <h1>Create Account</h1>
    <form method="post" action="<?= url('register') ?>" class="row g-3">
        <?= csrf_field() ?>
        <div class="col-md-6"><input class="form-control" name="name" placeholder="Full name" required></div>
        <div class="col-md-6"><input class="form-control" type="email" name="email" placeholder="Email" required></div>
        <div class="col-md-6"><input class="form-control" name="phone" placeholder="Phone / WhatsApp" required></div>
        <div class="col-md-6"><input class="form-control" type="password" name="password" placeholder="Password" required></div>
        <div class="col-md-6"><select class="form-select" name="role" required><option value="client">Client (Post Tasks)</option><option value="worker">Worker (Find Jobs)</option></select></div>
        <div class="col-md-6"><select class="form-select" name="community_id"><option value="">Select Banda zone</option><?php foreach ($communities as $c): ?><option value="<?= e($c['id']) ?>"><?= e($c['name']) ?></option><?php endforeach; ?></select></div>
        <div class="col-12"><button class="btn btn-success w-100">Register</button></div>
    </form>
</div>
