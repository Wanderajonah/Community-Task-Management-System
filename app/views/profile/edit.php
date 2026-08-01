<?php
$p = $profile;
$__community = '';
foreach ($communities as $c) {
    if ((int)($p['community_id'] ?? 0) === (int)$c['id']) {
        $__community = $c['name'];
        break;
    }
}
$__isWorker = auth()['role'] === 'worker';
$__memberSince = $p['created_at'] ? date('M Y', strtotime($p['created_at'])) : '—';
$__verif = $p['verification_status'] ?? 'pending';
?>
<div class="dash-hero">
    <div>
        <h1>My Profile</h1>
        <p>Keep your identity, location and availability accurate to build trust.</p>
    </div>
    <div class="dash-hero-actions">
        <a class="dash-btn dash-btn-ghost" href="<?= url('dashboard') ?>"><i class="bi bi-speedometer2"></i> Dashboard</a>
    </div>
</div>

<form method="post" action="<?= url('profile') ?>" class="dash-grid dash-profile-grid">
    <?= csrf_field() ?>

    <aside class="dash-panel dash-identity">
        <div class="dash-identity-top">
            <span class="dash-avatar dash-avatar-xl"><?= e(initials($p['name'] ?? '')) ?></span>
            <h2><?= e($p['name']) ?></h2>
            <span class="dash-pill dash-pill-<?= $__isWorker ? 'accepted' : 'default' ?>"><?= $__isWorker ? 'Worker' : 'Client' ?></span>
            <p class="dash-identity-email"><?= e($p['email']) ?></p>
        </div>
        <ul class="dash-identity-list">
            <li><i class="bi bi-telephone"></i><div><small>Phone</small><strong><?= e($p['phone']) ?></strong></div></li>
            <li><i class="bi bi-geo-alt"></i><div><small>Community</small><strong><?= $__community ?: 'Banda general' ?></strong></div></li>
            <li><i class="bi bi-calendar-check"></i><div><small>Member since</small><strong><?= e($__memberSince) ?></strong></div></li>
            <li><i class="bi bi-shield-check"></i><div><small>Account status</small><strong><?= e(ucfirst($p['status'] ?? 'active')) ?></strong></div></li>
        </ul>
        <?php if ($__isWorker): ?>
            <div class="dash-verif">
                <i class="bi bi-patch-check"></i>
                <div class="dash-verif-body">
                    <strong>Verification</strong>
                    <small>Shown to clients when you apply</small>
                </div>
                <span class="dash-verif-badge <?= e($__verif === 'verified' ? 'verified' : ($__verif === 'rejected' ? 'rejected' : 'pending')) ?>"><?= e($__verif) ?></span>
            </div>
        <?php endif; ?>
    </aside>

    <div class="dash-profile-forms">
        <div class="dash-panel">
            <div class="dash-panel-head">
                <h3><i class="bi bi-person-badge"></i> Account details</h3>
            </div>
            <div class="dash-form-body row g-3">
                <div class="col-md-6"><label class="form-label">Name</label><input class="form-control" name="name" value="<?= e($p['name'] ?? '') ?>" required></div>
                <div class="col-md-6"><label class="form-label">Phone</label><input class="form-control" name="phone" value="<?= e($p['phone'] ?? '') ?>" required></div>
                <div class="col-md-6"><label class="form-label">Community</label><select class="form-select" name="community_id"><option value="">Banda general</option><?php foreach ($communities as $c): ?><option value="<?= e($c['id']) ?>" <?= ($p['community_id'] ?? '') == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select></div>
                <div class="col-md-6"><label class="form-label">National ID / Verification Ref</label><input class="form-control" name="national_id" value="<?= e($p['national_id'] ?? '') ?>"></div>
                <div class="col-12"><label class="form-label">Address</label><input class="form-control" name="address" value="<?= e($p['address'] ?? '') ?>"></div>
                <div class="col-12"><label class="form-label">Bio</label><textarea class="form-control" name="bio" rows="4"><?= e($p['bio'] ?? '') ?></textarea></div>
            </div>
        </div>

        <?php if ($__isWorker): ?>
            <div class="dash-panel">
                <div class="dash-panel-head">
                    <h3><i class="bi bi-person-gear"></i> Worker details</h3>
                </div>
                <div class="dash-form-body row g-3">
                    <div class="col-md-3"><label class="form-label">Experience years</label><input class="form-control" type="number" name="experience_years" value="<?= e($p['experience_years'] ?? 0) ?>"></div>
                    <div class="col-md-3"><label class="form-label">Availability</label><select class="form-select" name="availability_status"><?php foreach (['available', 'busy', 'offline'] as $av): ?><option <?= ($p['availability_status'] ?? 'available') === $av ? 'selected' : '' ?>><?= $av ?></option><?php endforeach; ?></select></div>
                    <div class="col-md-3"><label class="form-label">Hourly rate (UGX)</label><input class="form-control" type="number" name="hourly_rate" value="<?= e($p['hourly_rate'] ?? '') ?>"></div>
                    <div class="col-md-3"><label class="form-label">Portfolio URL</label><input class="form-control" name="portfolio_url" value="<?= e($p['portfolio_url'] ?? '') ?>"></div>
                </div>
            </div>
        <?php endif; ?>

        <div class="dash-panel dash-panel-pad">
            <div class="dash-form-submit">
                <button class="dash-btn dash-btn-primary" type="submit"><i class="bi bi-check-lg"></i> Save Profile</button>
            </div>
        </div>
    </div>
</form>
