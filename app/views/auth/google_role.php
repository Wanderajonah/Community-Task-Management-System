<div class="auth-card">
    <h1>Finish creating your account</h1>
    <p class="auth-lede">One more step before you can use CTMS.</p>

    <div class="google-account mb-3">
        <img src="<?= e($pending['picture']) ?>" alt="" width="44" height="44" class="rounded-circle">
        <div>
            <strong><?= e($pending['name']) ?></strong>
            <small><?= e($pending['email']) ?></small>
        </div>
    </div>

    <form method="post" action="<?= url('auth/google/complete') ?>" class="row g-3">
        <?= csrf_field() ?>
        <div class="col-md-6">
            <label class="form-label">I am a</label>
            <select class="form-select" name="role" required>
                <option value="">Select account type</option>
                <option value="worker">Worker (looking for jobs)</option>
                <option value="client">Client / Organisation (posting jobs)</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label">Phone / WhatsApp</label>
            <input class="form-control" name="phone" placeholder="e.g. +256 700 000 000" required>
        </div>
        <div class="col-12">
            <label class="form-label">Banda zone</label>
            <select class="form-select" name="community_id"><option value="">Select Banda zone</option><?php foreach ($communities as $c): ?><option value="<?= e($c['id']) ?>"><?= e($c['name']) ?></option><?php endforeach; ?></select>
        </div>
        <div class="col-12"><button class="btn btn-success w-100">Finish sign up</button></div>
    </form>
</div>
