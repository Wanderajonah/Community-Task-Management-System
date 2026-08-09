<!doctype html>
<html lang="en" data-bs-theme="<?= e($_COOKIE['theme'] ?? 'light') ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? config('app.name')) ?> · <?= e(config('app.name')) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= asset('css/app.css') ?>" rel="stylesheet">
</head>
<body class="app-layout">
<div class="auth-shell">
    <?php if (empty($hide_brand)): ?>
    <div class="auth-brand">
        <span class="auth-brand-mark"><i class="bi bi-briefcase-fill"></i></span>
        <div class="auth-brand-text">
            <strong>Community Task Management System</strong>
            <small>Banda · Nakawa Division</small>
        </div>
    </div>
    <?php endif; ?>
    <main class="auth-main">
        <?php if ($msg = Session::flash('success')): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
        <?php if ($msg = Session::flash('info')): ?><div class="alert alert-info"><?= e($msg) ?></div><?php endif; ?>
        <?php if ($msg = Session::flash('error')): ?><div class="alert alert-danger"><?= e($msg) ?></div><?php endif; ?>
        <?= $content ?>
    </main>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
