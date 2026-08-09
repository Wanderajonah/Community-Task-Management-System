<div class="signup-split">
    <aside class="signup-brand-panel">
        <a href="<?= url('') ?>" class="signup-brand">
            <img src="<?= asset('images/logo.png') ?>" alt="Community Task Management System" class="signup-brand-img">
        </a>

        <div class="signup-brand-copy">
            <h2>Find work or hire help — right here in Banda.</h2>
            <p>Post a job in the morning, have a trusted neighbour at your door by afternoon. Join the community that keeps Banda working.</p>
            <ul class="signup-brand-points">
                <li><i class="bi bi-check-circle-fill"></i> Free to join, free to post</li>
                <li><i class="bi bi-check-circle-fill"></i> Hyper-local workers, verified by the community</li>
                <li><i class="bi bi-check-circle-fill"></i> Pay only when the job is done well</li>
            </ul>
        </div>

        <div class="signup-brand-mock">
            <?php $t = $featured ?? null; ?>
            <div class="mock-card">
                <div class="mock-card-head">
                    <span class="mock-pill"><?= e($t['category'] ?? 'Cleaning & repairs') ?></span>
                    <span class="mock-open">OPEN</span>
                </div>
                <strong><?= e($t['title'] ?? 'Clean the market stalls') ?></strong>
                <small><?php if ($t): ?><?= e(trim(($t['location'] ?? '') . ($t['community'] ? ' · ' . $t['community'] : ''))) ?><?php else: ?>Banda Market · Banda Zone B5<?php endif; ?></small>
                <div class="mock-card-meta">
                    <span><i class="bi bi-cash-coin"></i> <?= $t ? e(job_pay_text($t)) : 'UGX 8,000 / hr' ?></span>
                    <span><i class="bi bi-calendar-check"></i> <?= $t ? 'Due ' . e(date('M j', strtotime($t['due_at']))) : 'Due Aug 10' ?></span>
                </div>
            </div>
        </div>

        <p class="signup-brand-foot">Banda · Nakawa Division</p>
    </aside>

    <main class="signup-form-panel">
        <a class="signup-close" href="<?= url('/') ?>" data-home="<?= url('/') ?>" title="Close"><i class="bi bi-x-lg"></i></a>
        <h1>Create an account</h1>
        <p class="signup-lede">Sign up free and get instant access to every job in Banda.</p>

        <a class="btn btn-google w-100" href="<?= url('auth/google') ?>">
            <svg viewBox="0 0 48 48" width="18" height="18" aria-hidden="true"><path fill="#FFC107" d="M43.6 20.1H42V20H24v8h11.3C33.7 32.7 29.2 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.9 1.2 8 3l5.7-5.7C34.5 6.1 29.5 4 24 4 13 4 4 13 4 24s9 20 20 20 20-9 20-20c0-1.3-.1-2.6-.4-3.9z"/><path fill="#FF3D00" d="M6.3 14.7l6.6 4.8C14.7 15.1 19 12 24 12c3.1 0 5.9 1.2 8 3l5.7-5.7C34.5 6.1 29.5 4 24 4 16.3 4 9.7 8.3 6.3 14.7z"/><path fill="#4CAF50" d="M24 44c5.2 0 9.9-2 13.4-5.2l-6.2-5.2C29.2 35.1 26.7 36 24 36c-5.2 0-9.6-3.3-11.3-8l-6.5 5C9.5 39.6 16.2 44 24 44z"/><path fill="#1976D2" d="M43.6 20.1H42V20H24v8h11.3c-.8 2.3-2.3 4.3-4.2 5.7l6.2 5.2C36.9 41.2 44 36 44 24c0-1.3-.1-2.6-.4-3.9z"/></svg>
            Continue with Google
        </a>
        <div class="auth-divider"><span>or register with your email</span></div>

        <form method="post" action="<?= url('register') ?>" class="signup-form">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-12"><input class="form-control" name="name" placeholder="Full name" required></div>
                <div class="col-md-6"><input class="form-control" type="email" name="email" placeholder="Email address" required></div>
                <div class="col-md-6"><input class="form-control" name="phone" placeholder="Phone / WhatsApp" required></div>
                <div class="col-12"><div class="password-field"><input class="form-control" type="password" name="password" placeholder="Password" required autocomplete="new-password"><button type="button" class="password-toggle" aria-label="Show password"><i class="bi bi-eye"></i></button></div></div>
                <div class="col-md-6"><select class="form-select" name="role" required>
                    <option value="">I am a…</option>
                    <option value="worker">Worker (looking for jobs)</option>
                    <option value="client">Client / Organisation (posting jobs)</option>
                </select></div>
                <div class="col-md-6"><select class="form-select" name="community_id"><option value="">Select Banda zone</option><?php foreach ($communities as $c): ?><option value="<?= e($c['id']) ?>"><?= e($c['name']) ?></option><?php endforeach; ?></select></div>
            </div>
            <button class="btn signup-submit w-100">Create account</button>
            <p class="signup-switch">Already have an account? <a href="<?= url('login') ?>">Sign in</a></p>
        </form>
    </main>
</div>
